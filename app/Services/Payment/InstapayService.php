<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InstapayService
{
    protected string $apiKey;
    protected string $apiSecret;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.instapay.key');
        $this->apiSecret = config('services.instapay.secret');
        $this->baseUrl = config('services.instapay.url');
    }

    public function initializePayment(array $data): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->generateToken(),
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/payments/initialize', [
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'USD',
                'reference' => $data['reference'],
                'callback_url' => route('payment.instapay.callback'),
                'metadata' => [
                    'user_id' => $data['user_id'],
                    'purpose' => $data['purpose'] ?? 'payment',
                    'customer_email' => $data['email'],
                ],
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            throw new \Exception($response->json()['message'] ?? 'Failed to initialize payment');
        } catch (\Exception $e) {
            Log::error('Instapay initialization failed', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function verifyPayment(string $reference): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->generateToken(),
                'Accept' => 'application/json',
            ])->get($this->baseUrl . '/payments/verify/' . $reference);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            throw new \Exception($response->json()['message'] ?? 'Failed to verify payment');
        } catch (\Exception $e) {
            Log::error('Instapay verification failed', [
                'error' => $e->getMessage(),
                'reference' => $reference,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function processWebhook(array $payload): void
    {
        if (!$this->validateWebhookSignature($payload)) {
            Log::error('Invalid Instapay webhook signature');
            return;
        }

        try {
            match ($payload['event']) {
                'payment.success' => $this->handleSuccessfulPayment($payload['data']),
                'payment.failed' => $this->handleFailedPayment($payload['data']),
                'payment.pending' => $this->handlePendingPayment($payload['data']),
                default => Log::info('Unhandled Instapay webhook event', ['event' => $payload['event']]),
            };
        } catch (\Exception $e) {
            Log::error('Failed to process Instapay webhook', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);
        }
    }

    protected function generateToken(): string
    {
        return base64_encode($this->apiKey . ':' . $this->apiSecret);
    }

    protected function validateWebhookSignature(array $payload): bool
    {
        $signature = request()->header('X-Instapay-Signature');
        $expected = hash_hmac('sha256', json_encode($payload), $this->apiSecret);

        return hash_equals($expected, $signature);
    }

    protected function handleSuccessfulPayment(array $data): void
    {
        Payment::where('reference', $data['reference'])->update([
            'status' => 'completed',
            'processed_at' => now(),
            'metadata' => array_merge(
                Payment::where('reference', $data['reference'])->value('metadata') ?? [],
                ['instapay_data' => $data]
            ),
        ]);
    }

    protected function handleFailedPayment(array $data): void
    {
        Payment::where('reference', $data['reference'])->update([
            'status' => 'failed',
            'metadata' => array_merge(
                Payment::where('reference', $data['reference'])->value('metadata') ?? [],
                ['instapay_data' => $data, 'failure_reason' => $data['reason'] ?? null]
            ),
        ]);
    }

    protected function handlePendingPayment(array $data): void
    {
        Payment::where('reference', $data['reference'])->update([
            'status' => 'pending',
            'metadata' => array_merge(
                Payment::where('reference', $data['reference'])->value('metadata') ?? [],
                ['instapay_data' => $data]
            ),
        ]);
    }
}
