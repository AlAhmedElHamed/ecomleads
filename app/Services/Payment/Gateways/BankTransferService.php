<?php

namespace App\Services\Payment\Gateways;

use App\Models\PaymentGateway;
use App\Models\PaymentVerification;
use App\Models\Transaction;
use Illuminate\Support\Str;

class BankTransferService implements PaymentGatewayInterface
{
    protected PaymentGateway $gateway;

    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function createPayment(Transaction $transaction): array
    {
        // Create payment verification record
        $verification = PaymentVerification::create([
            'transaction_id' => $transaction->id,
            'status' => 'pending',
            'verification_type' => 'bank_transfer',
            'risk_score' => 0,
            'verification_data' => [
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
                'bank_details' => [
                    'bank_name' => $this->gateway->getConfigValue('bank_name'),
                    'account_number' => $this->gateway->getConfigValue('account_number'),
                    'swift_code' => $this->gateway->getConfigValue('swift_code'),
                    'iban' => $this->gateway->getConfigValue('iban'),
                    'account_name' => $this->gateway->getConfigValue('account_name'),
                ],
                'customer_details' => [
                    'name' => $transaction->metadata['customer_name'] ?? '',
                    'phone' => $transaction->metadata['phone'] ?? '',
                    'email' => $transaction->metadata['email'] ?? '',
                ],
                'transfer_instructions' => [
                    'reference' => $transaction->reference,
                    'amount' => $transaction->getTotalAmount(),
                    'currency' => $transaction->currency,
                    'expiry' => now()->addHours(24)->toIso8601String(),
                ],
            ],
        ]);

        // Calculate and update risk score
        $verification->update([
            'risk_score' => $verification->calculateRiskScore()
        ]);

        return [
            'status' => 'pending_transfer',
            'bank_details' => $verification->verification_data['bank_details'],
            'transfer_instructions' => $verification->verification_data['transfer_instructions'],
            'verification_id' => $verification->id,
            'requires_manual_review' => $verification->requiresManualReview(),
        ];
    }

    public function handleWebhook(array $payload): ?Transaction
    {
        // Validate transfer receipt
        $transaction = Transaction::where('reference', $payload['reference'])->firstOrFail();
        
        // Create or update verification record
        $verification = PaymentVerification::firstOrCreate(
            [
                'transaction_id' => $transaction->id,
                'verification_type' => 'bank_transfer',
            ],
            [
                'status' => 'pending',
                'risk_score' => 0,
                'verification_data' => [
                    'transfer_receipt' => $payload['receipt'] ?? null,
                    'transfer_date' => $payload['transfer_date'] ?? null,
                    'bank_reference' => $payload['bank_reference'] ?? null,
                    'amount' => $payload['amount'] ?? null,
                    'currency' => $payload['currency'] ?? null,
                    'sender_details' => $payload['sender'] ?? null,
                ],
            ]
        );

        // Update verification data if record exists
        if (!$verification->wasRecentlyCreated) {
            $verification->update([
                'verification_data' => array_merge(
                    $verification->verification_data ?? [],
                    [
                        'transfer_receipt' => $payload['receipt'] ?? null,
                        'transfer_date' => $payload['transfer_date'] ?? null,
                        'bank_reference' => $payload['bank_reference'] ?? null,
                        'amount' => $payload['amount'] ?? null,
                        'currency' => $payload['currency'] ?? null,
                        'sender_details' => $payload['sender'] ?? null,
                    ]
                ),
            ]);
        }

        // Calculate and update risk score
        $verification->update([
            'risk_score' => $verification->calculateRiskScore()
        ]);

        // If manual review is not required and verification passes basic checks
        if (!$verification->requiresManualReview() && $this->verifyTransferDetails($verification)) {
            $verification->approve(null, [
                'auto_approved' => true,
                'verification_time' => now(),
            ]);

            $transaction->markAsCompleted([
                'verification_id' => $verification->id,
                'auto_approved' => true,
            ]);
        }

        return $transaction;
    }

    public function refund(Transaction $transaction, float $amount): array
    {
        throw new \Exception('Refunds must be processed manually for bank transfers');
    }

    protected function verifyTransferDetails(PaymentVerification $verification): bool
    {
        $data = $verification->verification_data;
        $transaction = $verification->transaction;

        // Verify amount matches
        if (($data['amount'] ?? 0) != $transaction->getTotalAmount()) {
            return false;
        }

        // Verify currency matches
        if (($data['currency'] ?? '') != $transaction->currency) {
            return false;
        }

        // Verify transfer is not too old (within 24 hours)
        if (isset($data['transfer_date'])) {
            $transferDate = \Carbon\Carbon::parse($data['transfer_date']);
            if ($transferDate->diffInHours(now()) > 24) {
                return false;
            }
        }

        // Verify required documents are present
        if (empty($data['transfer_receipt']) || empty($data['bank_reference'])) {
            return false;
        }

        return true;
    }
}
