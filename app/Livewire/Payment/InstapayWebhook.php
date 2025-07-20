<?php

namespace App\Livewire\Payment;

use Livewire\Component;
use App\Models\InstapayTransaction;
use Illuminate\Support\Facades\Log;

class InstapayWebhook extends Component
{
    public function handle()
    {
        $payload = request()->all();
        
        Log::info('Instapay webhook received', $payload);

        try {
            // Verify the webhook signature
            if (!$this->verifySignature($payload)) {
                Log::error('Invalid Instapay webhook signature');
                return response()->json(['error' => 'Invalid signature'], 400);
            }

            // Process the webhook based on event type
            switch ($payload['event'] ?? '') {
                case 'payment.success':
                    return $this->handlePaymentSuccess($payload);
                case 'payment.failed':
                    return $this->handlePaymentFailed($payload);
                case 'refund.processed':
                    return $this->handleRefundProcessed($payload);
                default:
                    Log::warning('Unknown webhook event', ['event' => $payload['event'] ?? null]);
                    return response()->json(['error' => 'Unknown event'], 400);
            }
        } catch (\Exception $e) {
            Log::error('Error processing Instapay webhook', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);

            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    protected function verifySignature($payload)
    {
        // Implement signature verification logic here
        // This is just a placeholder - implement according to Instapay's requirements
        return true;
    }

    protected function handlePaymentSuccess($payload)
    {
        $transaction = InstapayTransaction::where('transaction_id', $payload['transaction_id'])->first();
        
        if (!$transaction) {
            Log::error('Transaction not found', ['transaction_id' => $payload['transaction_id']]);
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        $transaction->update([
            'status' => 'completed',
            'metadata' => array_merge($transaction->metadata ?? [], [
                'webhook_received_at' => now(),
                'webhook_payload' => $payload,
            ]),
        ]);

        return response()->json(['success' => true]);
    }

    protected function handlePaymentFailed($payload)
    {
        $transaction = InstapayTransaction::where('transaction_id', $payload['transaction_id'])->first();
        
        if (!$transaction) {
            Log::error('Transaction not found', ['transaction_id' => $payload['transaction_id']]);
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        $transaction->update([
            'status' => 'failed',
            'metadata' => array_merge($transaction->metadata ?? [], [
                'webhook_received_at' => now(),
                'webhook_payload' => $payload,
                'failure_reason' => $payload['reason'] ?? 'Unknown error',
            ]),
        ]);

        return response()->json(['success' => true]);
    }

    protected function handleRefundProcessed($payload)
    {
        $transaction = InstapayTransaction::where('transaction_id', $payload['transaction_id'])->first();
        
        if (!$transaction) {
            Log::error('Transaction not found', ['transaction_id' => $payload['transaction_id']]);
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        $transaction->update([
            'status' => 'refunded',
            'refunded_amount' => $payload['refund_amount'] ?? 0,
            'metadata' => array_merge($transaction->metadata ?? [], [
                'webhook_received_at' => now(),
                'webhook_payload' => $payload,
                'refund_id' => $payload['refund_id'] ?? null,
            ]),
        ]);

        return response()->json(['success' => true]);
    }

    public function render()
    {
        return response()->json(['error' => 'Method not allowed'], 405);
    }
}
