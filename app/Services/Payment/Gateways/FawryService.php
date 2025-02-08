<?php

namespace App\Services\Payment\Gateways;

use App\Models\PaymentGateway;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FawryService implements PaymentGatewayInterface
{
    protected string $baseUrl;
    protected PaymentGateway $gateway;

    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
        $this->baseUrl = $gateway->getConfigValue('sandbox_mode')
            ? 'https://atfawry.fawrystaging.com/ECommerceWeb/api/payments/'
            : 'https://www.atfawry.com/ECommerceWeb/api/payments/';
    }

    public function createPayment(Transaction $transaction): array
    {
        $merchantCode = $this->gateway->getConfigValue('merchant_code');
        $securityKey = $this->gateway->getConfigValue('security_key');
        $merchantRefNum = $transaction->reference;

        $params = [
            'merchantCode' => $merchantCode,
            'merchantRefNum' => $merchantRefNum,
            'customerProfileId' => $transaction->team_id,
            'customerMobile' => $transaction->metadata['phone'] ?? '',
            'customerEmail' => $transaction->metadata['email'] ?? '',
            'amount' => $transaction->getTotalAmount(),
            'currencyCode' => 'EGP',
            'language' => app()->getLocale(),
            'chargeItems' => [
                [
                    'itemId' => $transaction->reference,
                    'description' => 'Wallet Recharge',
                    'price' => $transaction->amount,
                    'quantity' => 1,
                ],
            ],
            'signature' => $this->generateSignature([
                $merchantCode,
                $merchantRefNum,
                $transaction->team_id,
                $transaction->getTotalAmount(),
                $securityKey,
            ]),
        ];

        $response = Http::post($this->baseUrl . 'init', $params);
        $data = $response->json();

        if (!$response->successful() || ($data['statusCode'] ?? 0) !== 200) {
            throw new \Exception($data['statusDescription'] ?? 'Failed to create Fawry payment');
        }

        return [
            'provider_reference' => $data['referenceNumber'],
            'payment_url' => $data['paymentURL'],
            'expiry_date' => $data['expirationTime'],
            'provider_response' => $data,
        ];
    }

    public function handleWebhook(array $payload): ?Transaction
    {
        $signature = $this->generateSignature([
            $payload['merchantRefNumber'],
            $payload['referenceNumber'],
            $payload['paymentAmount'],
            $payload['paymentStatus'],
            $this->gateway->getConfigValue('security_key'),
        ]);

        if ($signature !== ($payload['signature'] ?? '')) {
            throw new \Exception('Invalid Fawry webhook signature');
        }

        $transaction = Transaction::where('reference', $payload['merchantRefNumber'])
            ->where('provider_reference', $payload['referenceNumber'])
            ->first();

        if (!$transaction) {
            throw new \Exception('Transaction not found');
        }

        switch ($payload['paymentStatus']) {
            case 'PAID':
                $transaction->markAsCompleted($payload);
                break;
            case 'EXPIRED':
            case 'FAILED':
                $transaction->markAsFailed($payload);
                break;
            case 'REFUNDED':
                $transaction->markAsRefunded($payload);
                break;
        }

        return $transaction;
    }

    public function refund(Transaction $transaction, float $amount): array
    {
        if (!$transaction->isRefundable() || $amount > $transaction->getRefundableAmount()) {
            throw new \Exception('Transaction cannot be refunded');
        }

        $params = [
            'merchantCode' => $this->gateway->getConfigValue('merchant_code'),
            'referenceNumber' => $transaction->provider_reference,
            'refundAmount' => $amount,
            'reason' => 'Customer request',
            'signature' => $this->generateSignature([
                $this->gateway->getConfigValue('merchant_code'),
                $transaction->provider_reference,
                $amount,
                $this->gateway->getConfigValue('security_key'),
            ]),
        ];

        $response = Http::post($this->baseUrl . 'refund', $params);
        $data = $response->json();

        if (!$response->successful() || ($data['statusCode'] ?? 0) !== 200) {
            throw new \Exception($data['statusDescription'] ?? 'Failed to process refund');
        }

        return [
            'provider_reference' => $data['refundReferenceNumber'],
            'status' => $data['refundStatus'],
            'provider_response' => $data,
        ];
    }

    protected function generateSignature(array $elements): string
    {
        return hash('sha256', implode('', $elements));
    }
}
