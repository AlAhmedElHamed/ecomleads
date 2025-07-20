<?php

namespace App\Livewire\Payment;

use Livewire\Component;
use App\Models\InstapayTransaction;
use Illuminate\Support\Facades\Log;

class InstapayCallback extends Component
{
    public function handle()
    {
        $payload = request()->all();
        
        Log::info('Instapay callback received', $payload);

        try {
            // Verify the callback signature
            if (!$this->verifySignature($payload)) {
                Log::error('Invalid Instapay callback signature');
                return response()->json(['error' => 'Invalid signature'], 400);
            }

            // Update the transaction status
            $transaction = InstapayTransaction::where('transaction_id', $payload['transaction_id'])->first();
            
            if (!$transaction) {
                Log::error('Transaction not found', ['transaction_id' => $payload['transaction_id']]);
                return response()->json(['error' => 'Transaction not found'], 404);
            }

            $transaction->update([
                'status' => $payload['status'],
                'metadata' => array_merge($transaction->metadata ?? [], [
                    'callback_received_at' => now(),
                    'callback_payload' => $payload,
                ]),
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error processing Instapay callback', [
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

    public function render()
    {
        return response()->json(['error' => 'Method not allowed'], 405);
    }
}
