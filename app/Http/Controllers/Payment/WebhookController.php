<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function handleFawry(Request $request): JsonResponse
    {
        try {
            $transaction = $this->paymentService->handleWebhook('fawry', $request->all());

            return response()->json([
                'status' => 'success',
                'transaction_status' => $transaction?->status,
            ]);
        } catch (\Exception $e) {
            Log::error('Fawry webhook error', [
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function handleVodafoneCash(Request $request): JsonResponse
    {
        try {
            $transaction = $this->paymentService->handleWebhook('vodafone_cash', $request->all());

            return response()->json([
                'status' => 'success',
                'transaction_status' => $transaction?->status,
            ]);
        } catch (\Exception $e) {
            Log::error('Vodafone Cash webhook error', [
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function handleOrangeMoney(Request $request): JsonResponse
    {
        try {
            $transaction = $this->paymentService->handleWebhook('orange_money', $request->all());

            return response()->json([
                'status' => 'success',
                'transaction_status' => $transaction?->status,
            ]);
        } catch (\Exception $e) {
            Log::error('Orange Money webhook error', [
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function handleEtisalatCash(Request $request): JsonResponse
    {
        try {
            $transaction = $this->paymentService->handleWebhook('etisalat_cash', $request->all());

            return response()->json([
                'status' => 'success',
                'transaction_status' => $transaction?->status,
            ]);
        } catch (\Exception $e) {
            Log::error('Etisalat Cash webhook error', [
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function handleMeeza(Request $request): JsonResponse
    {
        try {
            $transaction = $this->paymentService->handleWebhook('meeza', $request->all());

            return response()->json([
                'status' => 'success',
                'transaction_status' => $transaction?->status,
            ]);
        } catch (\Exception $e) {
            Log::error('Meeza webhook error', [
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function handleInstapay(Request $request): JsonResponse
    {
        try {
            $transaction = $this->paymentService->handleWebhook('instapay', $request->all());

            return response()->json([
                'status' => 'success',
                'transaction_status' => $transaction?->status,
            ]);
        } catch (\Exception $e) {
            Log::error('InstaPay webhook error', [
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function handleBankTransfer(Request $request): JsonResponse
    {
        try {
            $transaction = $this->paymentService->handleWebhook('bank_transfer', $request->all());

            return response()->json([
                'status' => 'success',
                'transaction_status' => $transaction?->status,
            ]);
        } catch (\Exception $e) {
            Log::error('Bank Transfer webhook error', [
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
