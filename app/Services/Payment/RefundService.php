<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Models\Refund;
use App\Models\User;
use App\Services\Payment\Gateways\PaymentGatewayInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RefundService
{
    public function __construct(
        protected PaymentService $paymentService,
        protected PaymentGatewayInterface $gateway
    ) {}

    public function request(Payment $payment, array $data, User $requester): Refund
    {
        return DB::transaction(function () use ($payment, $data, $requester) {
            // Validate payment is refundable
            if (!$this->isRefundable($payment)) {
                throw new \Exception('Payment is not refundable');
            }

            // Validate refund amount
            $amount = $data['amount'] ?? $payment->amount;
            if ($amount > $payment->amount) {
                throw new \Exception('Refund amount cannot exceed payment amount');
            }

            // Check for existing refunds
            $existingRefundAmount = $payment->refunds()
                ->whereIn('status', [Refund::STATUS_PENDING, Refund::STATUS_APPROVED, Refund::STATUS_PROCESSING, Refund::STATUS_COMPLETED])
                ->sum('amount');

            if (($existingRefundAmount + $amount) > $payment->amount) {
                throw new \Exception('Total refund amount would exceed payment amount');
            }

            return Refund::create([
                'payment_id' => $payment->id,
                'amount' => $amount,
                'currency' => $payment->currency,
                'reason' => $data['reason'],
                'status' => Refund::STATUS_PENDING,
                'refund_method' => $payment->payment_method,
                'metadata' => [
                    'payment_reference' => $payment->reference_id,
                    'customer_email' => $payment->customer_email,
                    'notes' => $data['notes'] ?? null,
                ],
                'requested_by' => $requester->id,
            ]);
        });
    }

    public function approve(Refund $refund, User $approver): Refund
    {
        if (!$refund->isPending()) {
            throw new \Exception('Refund is not in pending status');
        }

        $refund->update([
            'status' => Refund::STATUS_APPROVED,
            'approved_by' => $approver->id,
        ]);

        // Process the refund immediately if possible
        try {
            return $this->process($refund);
        } catch (\Exception $e) {
            Log::error('Failed to process refund after approval', [
                'refund_id' => $refund->id,
                'error' => $e->getMessage(),
            ]);
            return $refund;
        }
    }

    public function reject(Refund $refund, User $approver, string $reason): Refund
    {
        if (!$refund->isPending()) {
            throw new \Exception('Refund is not in pending status');
        }

        return $refund->update([
            'status' => Refund::STATUS_REJECTED,
            'approved_by' => $approver->id,
            'metadata' => array_merge($refund->metadata ?? [], [
                'rejection_reason' => $reason,
                'rejected_at' => now()->toIso8601String(),
            ]),
        ]);
    }

    public function process(Refund $refund): Refund
    {
        if (!$refund->isProcessable()) {
            throw new \Exception('Refund is not in processable status');
        }

        try {
            $refund->update(['status' => Refund::STATUS_PROCESSING]);

            // Process refund through payment gateway
            $result = $this->gateway->processRefund([
                'payment_id' => $refund->payment->reference_id,
                'amount' => $refund->amount,
                'currency' => $refund->currency,
                'reason' => $refund->reason,
                'metadata' => $refund->metadata,
            ]);

            $refund->update([
                'status' => Refund::STATUS_COMPLETED,
                'reference_id' => $result['reference_id'],
                'processed_at' => now(),
                'metadata' => array_merge($refund->metadata ?? [], [
                    'gateway_response' => $result,
                ]),
            ]);

            // Update payment status if fully refunded
            $this->updatePaymentStatus($refund->payment);

            return $refund;

        } catch (\Exception $e) {
            $refund->update([
                'status' => Refund::STATUS_FAILED,
                'metadata' => array_merge($refund->metadata ?? [], [
                    'error' => $e->getMessage(),
                    'failed_at' => now()->toIso8601String(),
                ]),
            ]);

            throw $e;
        }
    }

    protected function isRefundable(Payment $payment): bool
    {
        return $payment->status === 'completed' && 
               $payment->created_at->addDays(180)->isFuture() && // Within 180 days
               !in_array($payment->payment_method, ['crypto']); // Exclude non-refundable methods
    }

    protected function updatePaymentStatus(Payment $payment): void
    {
        $totalRefunded = $payment->refunds()
            ->where('status', Refund::STATUS_COMPLETED)
            ->sum('amount');

        if ($totalRefunded >= $payment->amount) {
            $payment->update(['status' => 'refunded']);
        } elseif ($totalRefunded > 0) {
            $payment->update(['status' => 'partially_refunded']);
        }
    }
}
