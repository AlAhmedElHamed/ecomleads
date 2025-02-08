<?php

namespace App\Services\Payment\Gateways;

use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class InstapayGateway implements PaymentGatewayInterface
{
    protected ?string $apiKey;
    protected ?string $apiSecret;
    protected ?string $baseUrl;
    protected ?string $webhookSecret;

    public function __construct()
    {
        $this->apiKey = config('services.instapay.key');
        $this->apiSecret = config('services.instapay.secret');
        $this->baseUrl = config('services.instapay.url');
        $this->webhookSecret = config('services.instapay.webhook_secret');
    }

    public function createPayment(Transaction $transaction): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->post("{$this->baseUrl}/payments", [
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
                'reference' => $transaction->reference,
                'description' => $transaction->description,
                'metadata' => [
                    'team_id' => $transaction->team_id,
                    'user_id' => $transaction->user_id,
                ],
                'success_url' => route('payments.success'),
                'cancel_url' => route('payments.cancel'),
                'webhook_url' => route('webhooks.instapay'),
            ]);

        return $response->json();
    }

    public function getPaymentStatus(string $paymentId): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get("{$this->baseUrl}/payments/{$paymentId}");

        return $response->json();
    }

    public function processRefund(Transaction $transaction): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->post("{$this->baseUrl}/refunds", [
                'payment_id' => $transaction->payment_id,
                'amount' => $transaction->amount,
                'reason' => $transaction->refund_reason,
                'metadata' => [
                    'team_id' => $transaction->team_id,
                    'user_id' => $transaction->user_id,
                ],
            ]);

        return $response->json();
    }

    public function validateWebhookSignature(string $signature, string $payload): bool
    {
        $calculatedSignature = hash_hmac('sha256', $payload, $this->webhookSecret);
        return hash_equals($calculatedSignature, $signature);
    }

    protected function getHeaders(): array
    {
        return [
            'Authorization' => 'Basic ' . base64_encode("{$this->apiKey}:{$this->apiSecret}"),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'X-Request-ID' => (string) Str::uuid(),
        ];
    }
}
