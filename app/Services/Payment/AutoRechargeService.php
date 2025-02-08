<?php

namespace App\Services\Payment;

use App\Models\Team;
use App\Models\Payment;
use App\Services\Payment\Gateways\PaymentGatewayInterface;
use Illuminate\Support\Facades\Log;

class AutoRechargeService
{
    public function __construct(
        protected PaymentGatewayInterface $gateway,
        protected PaymentService $paymentService
    ) {}

    public function setupAutoRecharge(Team $team, array $data): void
    {
        $team->update([
            'auto_recharge' => true,
            'auto_recharge_threshold' => $data['threshold'],
            'auto_recharge_amount' => $data['amount'],
            'auto_recharge_payment_method' => $data['payment_method'],
            'auto_recharge_metadata' => [
                'enabled_at' => now()->toIso8601String(),
                'enabled_by' => auth()->id(),
                'payment_method_details' => $data['payment_method_details'] ?? null,
            ],
        ]);
    }

    public function disableAutoRecharge(Team $team): void
    {
        $team->update([
            'auto_recharge' => false,
            'auto_recharge_metadata' => array_merge($team->auto_recharge_metadata ?? [], [
                'disabled_at' => now()->toIso8601String(),
                'disabled_by' => auth()->id(),
            ]),
        ]);
    }

    public function checkAndRecharge(Team $team): ?Payment
    {
        if (!$team->auto_recharge || !$this->shouldRecharge($team)) {
            return null;
        }

        try {
            // Create payment through gateway
            $paymentData = [
                'amount' => $team->auto_recharge_amount,
                'currency' => $team->currency ?? 'USD',
                'description' => 'Auto-recharge payment',
                'customer_email' => $team->billing_email,
                'customer_name' => $team->name,
                'payment_method' => $team->auto_recharge_payment_method,
                'metadata' => [
                    'type' => 'auto_recharge',
                    'team_id' => $team->id,
                    'threshold' => $team->auto_recharge_threshold,
                ],
            ];

            $payment = $this->paymentService->create($paymentData);

            // Process payment immediately if possible
            $this->paymentService->process($payment);

            // Log successful recharge
            Log::info('Auto-recharge successful', [
                'team_id' => $team->id,
                'payment_id' => $payment->id,
                'amount' => $payment->amount,
            ]);

            return $payment;

        } catch (\Exception $e) {
            // Log error and disable auto-recharge if payment fails
            Log::error('Auto-recharge failed', [
                'team_id' => $team->id,
                'error' => $e->getMessage(),
            ]);

            $this->disableAutoRecharge($team);
            
            // Notify team admins
            event(new AutoRechargeFailed($team, $e->getMessage()));

            throw $e;
        }
    }

    protected function shouldRecharge(Team $team): bool
    {
        // Get current balance
        $balance = $team->getBalance();

        // Check if balance is below threshold
        if ($balance > $team->auto_recharge_threshold) {
            return false;
        }

        // Check if there's a recent auto-recharge payment
        $recentRecharge = Payment::query()
            ->where('team_id', $team->id)
            ->where('metadata->type', 'auto_recharge')
            ->where('created_at', '>', now()->subHours(24))
            ->where('status', '!=', 'failed')
            ->exists();

        return !$recentRecharge;
    }
}
