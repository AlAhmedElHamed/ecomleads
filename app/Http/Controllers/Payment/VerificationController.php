<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\PaymentVerification;
use App\Models\Transaction;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VerificationController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function listPendingVerifications(Request $request): JsonResponse
    {
        $this->authorize('review-payments');

        $validator = Validator::make($request->all(), [
            'status' => 'in:pending,approved,rejected',
            'type' => 'string',
            'risk_min' => 'numeric|min:0|max:1',
            'risk_max' => 'numeric|min:0|max:1|gt:risk_min',
            'from_date' => 'date',
            'to_date' => 'date|after:from_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = PaymentVerification::with(['transaction', 'verifier'])
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->type, function ($q) use ($request) {
                $q->where('verification_type', $request->type);
            })
            ->when($request->risk_min, function ($q) use ($request) {
                $q->where('risk_score', '>=', $request->risk_min);
            })
            ->when($request->risk_max, function ($q) use ($request) {
                $q->where('risk_score', '<=', $request->risk_max);
            })
            ->when($request->from_date, function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->from_date);
            })
            ->when($request->to_date, function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->to_date);
            })
            ->orderBy('risk_score', 'desc')
            ->orderBy('created_at', 'asc');

        $verifications = $query->paginate();

        return response()->json([
            'verifications' => $verifications,
        ]);
    }

    public function getVerification(PaymentVerification $verification): JsonResponse
    {
        $this->authorize('review-payments');

        return response()->json([
            'verification' => $verification->load(['transaction', 'verifier']),
        ]);
    }

    public function approve(Request $request, PaymentVerification $verification): JsonResponse
    {
        $this->authorize('review-payments');

        if (!$verification->isPending()) {
            return response()->json([
                'error' => 'Verification has already been processed',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'notes' => 'string|max:1000',
            'metadata' => 'array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $verification->approve(
                auth()->user(),
                array_merge(
                    $request->metadata ?? [],
                    ['notes' => $request->notes]
                )
            );

            // Process the transaction based on verification type
            if ($verification->verification_type === 'instapay') {
                $this->processInstapayTransaction($verification->transaction);
            } elseif ($verification->verification_type === 'bank_transfer') {
                $this->processBankTransferTransaction($verification->transaction);
            }

            return response()->json([
                'message' => 'Verification approved successfully',
                'verification' => $verification->fresh()->load(['transaction', 'verifier']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    public function reject(Request $request, PaymentVerification $verification): JsonResponse
    {
        $this->authorize('review-payments');

        if (!$verification->isPending()) {
            return response()->json([
                'error' => 'Verification has already been processed',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:1000',
            'notes' => 'string|max:1000',
            'metadata' => 'array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $verification->reject(
                auth()->user(),
                $request->reason,
                array_merge(
                    $request->metadata ?? [],
                    ['notes' => $request->notes]
                )
            );

            // Mark the transaction as failed
            $verification->transaction->markAsFailed([
                'reason' => $request->reason,
                'verification_id' => $verification->id,
            ]);

            return response()->json([
                'message' => 'Verification rejected successfully',
                'verification' => $verification->fresh()->load(['transaction', 'verifier']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    protected function processInstapayTransaction(Transaction $transaction): void
    {
        // Resubmit the transaction to InstaPay after manual approval
        $gateway = $transaction->paymentGateway;
        $service = $this->paymentService->getGatewayService($gateway);
        
        $paymentDetails = $service->createPayment($transaction);
        
        $transaction->update([
            'provider_reference' => $paymentDetails['provider_reference'],
            'provider_response' => $paymentDetails['provider_response'],
        ]);
    }

    protected function processBankTransferTransaction(Transaction $transaction): void
    {
        // For bank transfers, mark the transaction as completed after manual approval
        $transaction->markAsCompleted([
            'manual_approval' => true,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
    }
}
