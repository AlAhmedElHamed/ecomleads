<?php

namespace App\Services\Payment\Gateways;

use App\Models\Transaction;

interface PaymentGatewayInterface
{
    public function createPayment(Transaction $transaction): array;
    public function getPaymentStatus(string $paymentId): array;
    public function processRefund(Transaction $transaction): array;
    public function validateWebhookSignature(string $signature, string $payload): bool;
}
