<?php

namespace App\Services\Payment\Gateways;

use App\Models\PaymentGateway;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class VodafoneCashService implements PaymentGatewayInterface
{
    protected string $baseUrl;
    protected PaymentGateway $gateway;

    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
        $this->baseUrl = $gateway->getConfigValue('sandbox_mode')
            ? 'https://api-sandbox.vodafone.com.eg/payments/v1/'
            : 'https://api.vodafone.com.eg/payments/v1/';
    }

    public function createPayment(Transaction $transaction): array
    {
        $params = [
            'merchant_id' => $this->gateway->getConfigValue('merchant_id'),
            'merchant_transaction_id' => $transaction->reference,
            'amount' => $transaction->getTotalAmount(),
            'currency' => 'EGP',
            'customer_mobile' => $transaction->metadata['phone'] ?? '',
            'customer_email' => $transaction->metadata['email'] ?? '',
            'description' => 'Wallet Recharge',
            'callback_url' => route('webhooks.vodafone_cash'),
            'signature' => $this->generateSignature([
                $this->gateway->getConfigValue('merchant_id'),
                $transaction->reference,
                $transaction->getTotalAmount(),
                $this->gateway->getConfigValue('api_key'),
            ]),
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->getAccessToken(),
        ])->post($this->baseUrl . 'transactions', $params);

        $data = $response->json();

        if (!$response->successful()) {
            throw new \Exception($data['message'] ?? 'Failed to create Vodafone Cash payment');
        }

        return [
            'provider_reference' => $data['transaction_id'],
            'payment_url' => $data['payment_url'],
            'expiry_date' => now()->addHours(24),
            'provider_response' => $data,
        ];
    }

    public function handleWebhook(array $payload): ?Transaction
    {
        $signature = $this->generateSignature([
            $payload['merchant_id'],
            $payload['merchant_transaction_id'],
            $payload['transaction_id'],
            $payload['status'],
            $this->gateway->getConfigValue('api_key'),
        ]);

        if ($signature !== ($payload['signature'] ?? '')) {
            throw new \Exception('Invalid Vodafone Cash webhook signature');
        }

        $transaction = Transaction::where('reference', $payload['merchant_transaction_id'])
            ->where('provider_reference', $payload['transaction_id'])
            ->first();

        if (!$transaction) {
            throw new \Exception('Transaction not found');
        }

        switch ($payload['status']) {
            case 'SUCCESS':
                $transaction->markAsCompleted($payload);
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
        throw new \Exception('Refunds are not supported for Vodafone Cash payments');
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
