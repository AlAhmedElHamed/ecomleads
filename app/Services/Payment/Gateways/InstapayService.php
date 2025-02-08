<?php

namespace App\Services\Payment\Gateways;

use App\Models\PaymentGateway;
use App\Models\PaymentVerification;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class InstapayService implements PaymentGatewayInterface
{
    protected string $baseUrl;
    protected PaymentGateway $gateway;

    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
        $this->baseUrl = $gateway->getConfigValue('sandbox_mode')
            ? 'https://api.sandbox.instapay.com.eg/v1/'
            : 'https://api.instapay.com.eg/v1/';
    }

    public function createPayment(Transaction $transaction): array
    {
        // Create payment verification record first
        $verification = PaymentVerification::create([
            'transaction_id' => $transaction->id,
            'status' => 'pending',
            'verification_type' => 'instapay',
            'risk_score' => 0,
            'verification_data' => [
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
                'customer_name' => $transaction->metadata['customer_name'] ?? '',
                'customer_phone' => $transaction->metadata['phone'] ?? '',
                'customer_email' => $transaction->metadata['email'] ?? '',
                'bank_code' => $transaction->metadata['bank_code'] ?? '',
            ],
        ]);

        // Calculate and update risk score
        $verification->update([
            'risk_score' => $verification->calculateRiskScore()
        ]);

        // If risk score is high, require manual review before proceeding
        if ($verification->requiresManualReview()) {
            return [
                'status' => 'pending_review',
                'message' => 'Transaction requires manual review',
                'verification_id' => $verification->id,
            ];
        }

        // Proceed with InstaPay API call
        $params = [
            'merchant_id' => $this->gateway->getConfigValue('merchant_id'),
            'transaction_id' => $transaction->reference,
            'amount' => $transaction->getTotalAmount(),
            'currency' => 'EGP',
            'customer_name' => $transaction->metadata['customer_name'] ?? '',
            'customer_mobile' => $transaction->metadata['phone'] ?? '',
            'customer_email' => $transaction->metadata['email'] ?? '',
            'bank_code' => $transaction->metadata['bank_code'] ?? '',
            'description' => 'Wallet Recharge',
            'callback_url' => route('webhooks.instapay'),
            'signature' => $this->generateSignature([
                $this->gateway->getConfigValue('merchant_id'),
                $transaction->reference,
                $transaction->getTotalAmount(),
                $this->gateway->getConfigValue('api_key'),
            ]),
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->getAccessToken(),
        ])->post($this->baseUrl . 'payments', $params);

        $data = $response->json();

        if (!$response->successful()) {
            throw new \Exception($data['message'] ?? 'Failed to create InstaPay payment');
        }

        // Update verification record with API response
        $verification->update([
            'verification_data' => array_merge(
                $verification->verification_data ?? [],
                ['api_response' => $data]
            ),
        ]);

        return [
            'provider_reference' => $data['payment_id'],
            'payment_url' => $data['payment_url'],
            'expiry_date' => now()->addHours(24),
            'provider_response' => $data,
            'verification_id' => $verification->id,
        ];
    }

    public function handleWebhook(array $payload): ?Transaction
    {
        $signature = $this->generateSignature([
            $payload['merchant_id'],
            $payload['transaction_id'],
            $payload['payment_id'],
            $payload['status'],
            $this->gateway->getConfigValue('api_key'),
        ]);

        if ($signature !== ($payload['signature'] ?? '')) {
            throw new \Exception('Invalid InstaPay webhook signature');
        }

        $transaction = Transaction::where('reference', $payload['transaction_id'])
            ->where('provider_reference', $payload['payment_id'])
            ->first();

        if (!$transaction) {
            throw new \Exception('Transaction not found');
        }

        // Update verification record
        $verification = PaymentVerification::where('transaction_id', $transaction->id)
            ->latest()
            ->first();

        if ($verification) {
            $verification->update([
                'verification_data' => array_merge(
                    $verification->verification_data ?? [],
                    ['webhook_payload' => $payload]
                ),
            ]);
        }

        switch ($payload['status']) {
            case 'SUCCESS':
                if ($verification && !$verification->requiresManualReview()) {
                    $transaction->markAsCompleted($payload);
                }
                break;
            case 'FAILED':
                $transaction->markAsFailed($payload);
                break;
            case 'EXPIRED':
                $transaction->markAsFailed(array_merge($payload, ['reason' => 'Payment expired']));
                break;
        }

        return $transaction;
    }

    public function refund(Transaction $transaction, float $amount): array
    {
        throw new \Exception('Refunds are not supported for InstaPay payments');
    }

    protected function getAccessToken(): string
    {
        $response = Http::post($this->baseUrl . 'auth/token', [
            'grant_type' => 'client_credentials',
            'client_id' => $this->gateway->getConfigValue('merchant_id'),
            'client_secret' => $this->gateway->getConfigValue('api_key'),
        ]);

        $data = $response->json();

        if (!$response->successful()) {
            throw new \Exception($data['message'] ?? 'Failed to get access token');
        }

        return $data['access_token'];
    }

    protected function generateSignature(array $elements): string
    {
        return hash('sha256', implode('', $elements));
    }
}
