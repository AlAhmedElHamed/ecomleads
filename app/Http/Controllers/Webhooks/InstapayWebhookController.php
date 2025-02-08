<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Payment\Gateways\InstapayGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InstapayWebhookController extends Controller
{
    public function __construct(
        protected InstapayGateway $gateway
    ) {}

    public function handle(Request $request)
    {
        // Validate webhook signature
        if (!$this->gateway->validateWebhook($request->all(), $request->header())) {
            Log::warning('Invalid Instapay webhook signature', [
                'payload' => $request->all(),
                'headers' => $request->header(),
            ]);
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $payload = $request->all();
        $eventType = $payload['type'];
        $paymentId = $payload['data']['id'];

        try {
            switch ($eventType) {
                case 'payment.succeeded':
                    $this->handlePaymentSucceeded($payload['data']);
                    break;
                case 'payment.failed':
                    $this->handlePaymentFailed($payload['data']);
                    break;
                case 'refund.succeeded':
                    $this->handleRefundSucceeded($payload['data']);
                    break;
                case 'refund.failed':
                    $this->handleRefundFailed($payload['data']);
                    break;
                default:
                    Log::info('Unhandled Instapay webhook event', [
                        'type' => $eventType,
                        'payload' => $payload,
                    ]);
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Error processing Instapay webhook', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);
            return response()->json(['error' => 'Internal error'], 500);
        }
    }

    protected function handlePaymentSucceeded(array $data)
    {
        $payment = Payment::where('reference_id', $data['id'])->first();
        if (!$payment) {
            Log::error('Payment not found for Instapay webhook', ['data' => $data]);
            return;
        }

        $payment->update([
            'status' => 'completed',
            'completed_at' => now(),
            'metadata' => array_merge($payment->metadata ?? [], [
                'gateway_data' => $data,
            ]),
        ]);

        // Trigger any necessary events or notifications
        event(new PaymentCompleted($payment));
    }

    protected function handlePaymentFailed(array $data)
    {
        $payment = Payment::where('reference_id', $data['id'])->first();
        if (!$payment) {
            Log::error('Payment not found for Instapay webhook', ['data' => $data]);
            return;
        }

        $payment->update([
            'status' => 'failed',
            'metadata' => array_merge($payment->metadata ?? [], [
                'gateway_data' => $data,
                'failure_reason' => $data['failure_reason'] ?? 'Unknown error',
            ]),
        ]);

        // Trigger any necessary events or notifications
        event(new PaymentFailed($payment));
    }

    protected function handleRefundSucceeded(array $data)
    {
        $refund = Refund::where('reference_id', $data['id'])->first();
        if (!$refund) {
            Log::error('Refund not found for Instapay webhook', ['data' => $data]);
            return;
        }

        $refund->update([
            'status' => 'completed',
            'processed_at' => now(),
            'metadata' => array_merge($refund->metadata ?? [], [
                'gateway_data' => $data,
            ]),
        ]);

        // Update payment status
        $payment = $refund->payment;
        $totalRefunded = $payment->refunds()
            ->where('status', 'completed')
            ->sum('amount');

        if ($totalRefunded >= $payment->amount) {
            $payment->update(['status' => 'refunded']);
        } else {
            $payment->update(['status' => 'partially_refunded']);
        }

        // Trigger any necessary events or notifications
        event(new RefundCompleted($refund));
    }

    protected function handleRefundFailed(array $data)
    {
        $refund = Refund::where('reference_id', $data['id'])->first();
        if (!$refund) {
            Log::error('Refund not found for Instapay webhook', ['data' => $data]);
            return;
        }

        $refund->update([
            'status' => 'failed',
            'metadata' => array_merge($refund->metadata ?? [], [
                'gateway_data' => $data,
                'failure_reason' => $data['failure_reason'] ?? 'Unknown error',
            ]),
        ]);

        // Trigger any necessary events or notifications
        event(new RefundFailed($refund));
    }
}
