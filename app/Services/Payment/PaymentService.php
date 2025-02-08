<?php

namespace App\Services\Payment;

use App\Models\PaymentGateway;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\Payment\Gateways\FawryService;
use App\Services\Payment\Gateways\VodafoneCashService;
use Illuminate\Support\Str;

class PaymentService
{
    public function createPayment(
        Wallet $wallet,
        float $amount,
        PaymentGateway $gateway,
        array $metadata = []
    ): Transaction {
        if ($amount < $gateway->min_amount || ($gateway->max_amount > 0 && $amount > $gateway->max_amount)) {
            throw new \Exception('Amount is outside allowed range');
        }

        if (!in_array($wallet->currency, $gateway->supported_currencies)) {
            throw new \Exception('Currency not supported by payment gateway');
        }

        $fees = $gateway->calculateFees($amount);

        $transaction = Transaction::create([
            'reference' => (string) Str::uuid(),
            'payment_gateway_id' => $gateway->id,
            'wallet_id' => $wallet->id,
            'amount' => $amount,
            'currency' => $wallet->currency,
            'fees' => $fees,
            'status' => 'pending',
            'type' => 'payment',
            'metadata' => $metadata,
            'team_id' => $wallet->team_id,
            'created_by' => $wallet->created_by,
        ]);

        $service = $this->getGatewayService($gateway);
        $paymentDetails = $service->createPayment($transaction);

        $transaction->update([
            'provider_reference' => $paymentDetails['provider_reference'],
            'provider_response' => $paymentDetails['provider_response'],
        ]);

        return $transaction;
    }

    public function handleWebhook(string $provider, array $payload): ?Transaction
    {
        $gateway = PaymentGateway::where('provider', $provider)
            ->where('is_active', true)
            ->firstOrFail();

        $service = $this->getGatewayService($gateway);
        $transaction = $service->handleWebhook($payload);

        if ($transaction && $transaction->isCompleted()) {
            $this->processSuccessfulPayment($transaction);
        }

        return $transaction;
    }

    public function refundPayment(Transaction $transaction, float $amount): Transaction
    {
        if (!$transaction->isRefundable() || $amount > $transaction->getRefundableAmount()) {
            throw new \Exception('Transaction cannot be refunded');
        }

        $service = $this->getGatewayService($transaction->paymentGateway);
        $refundDetails = $service->refund($transaction, $amount);

        $refund = Transaction::create([
            'reference' => (string) Str::uuid(),
            'payment_gateway_id' => $transaction->payment_gateway_id,
            'wallet_id' => $transaction->wallet_id,
            'amount' => $amount,
            'currency' => $transaction->currency,
            'status' => 'pending',
            'type' => 'refund',
            'provider_reference' => $refundDetails['provider_reference'],
            'provider_response' => $refundDetails['provider_response'],
            'metadata' => [
                'original_transaction' => $transaction->reference,
                'reason' => 'Customer request',
            ],
            'team_id' => $transaction->team_id,
            'created_by' => auth()->id(),
            'parent_transaction_id' => $transaction->id,
        ]);

        if (($refundDetails['status'] ?? '') === 'completed') {
            $refund->markAsCompleted();
            $this->processSuccessfulRefund($refund);
        }

        return $refund;
    }

    protected function processSuccessfulPayment(Transaction $transaction): void
    {
        if ($transaction->type !== 'payment' || !$transaction->isCompleted()) {
            return;
        }

        $transaction->wallet->credit(
            $transaction->amount,
            ['transaction_reference' => $transaction->reference]
        );

        $transaction->wallet->updateBalance();

        if ($transaction->wallet->shouldAutoRecharge()) {
            $this->scheduleAutoRecharge($transaction->wallet);
        }
    }

    protected function processSuccessfulRefund(Transaction $transaction): void
    {
        if ($transaction->type !== 'refund' || !$transaction->isCompleted()) {
            return;
        }

        $transaction->wallet->debit(
            $transaction->amount,
            ['transaction_reference' => $transaction->reference]
        );

        $transaction->wallet->updateBalance();

        if ($transaction->parentTransaction) {
            if ($transaction->parentTransaction->getRefundableAmount() === 0) {
                $transaction->parentTransaction->markAsRefunded();
            }
        }
    }

    protected function scheduleAutoRecharge(Wallet $wallet): void
    {
        // Schedule auto-recharge job
        // This would be implemented based on your job queuing system
    }

    protected function getGatewayService(PaymentGateway $gateway): object
    {
        return match($gateway->provider) {
            'fawry' => new FawryService($gateway),
            'vodafone_cash' => new VodafoneCashService($gateway),
            default => throw new \Exception('Unsupported payment gateway'),
        };
    }
}
