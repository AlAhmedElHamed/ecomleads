<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function createPayment(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'wallet_id' => 'required|exists:wallets,id',
            'gateway_id' => 'required|exists:payment_gateways,id',
            'amount' => 'required|numeric|min:0.01',
            'metadata' => 'array',
            'metadata.phone' => 'required|string',
            'metadata.email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $wallet = Wallet::findOrFail($request->wallet_id);
            $gateway = PaymentGateway::findOrFail($request->gateway_id);

            $this->authorize('update', $wallet);

            $transaction = $this->paymentService->createPayment(
                $wallet,
                $request->amount,
                $gateway,
                $request->metadata ?? []
            );

            return response()->json([
                'transaction' => $transaction,
                'payment_url' => $transaction->provider_response['payment_url'] ?? null,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function getTransaction(Transaction $transaction): JsonResponse
    {
        $this->authorize('view', $transaction);

        return response()->json([
            'transaction' => $transaction->load(['paymentGateway', 'wallet']),
        ]);
    }

    public function listTransactions(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'wallet_id' => 'exists:wallets,id',
            'status' => 'in:pending,completed,failed,refunded',
            'type' => 'in:payment,refund,credit,debit',
            'from_date' => 'date',
            'to_date' => 'date|after:from_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = Transaction::query()
            ->with(['paymentGateway', 'wallet'])
            ->where('team_id', auth()->user()->currentTeam->id);

        if ($request->wallet_id) {
            $query->where('wallet_id', $request->wallet_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $transactions = $query->latest()->paginate();

        return response()->json([
            'transactions' => $transactions,
        ]);
    }

    public function refundTransaction(Request $request, Transaction $transaction): JsonResponse
    {
        $this->authorize('refund', $transaction);

        $validator = Validator::make($request->all(), [
            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:' . $transaction->getRefundableAmount(),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $refund = $this->paymentService->refundPayment($transaction, $request->amount);

            return response()->json([
                'refund' => $refund->load(['paymentGateway', 'wallet', 'parentTransaction']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
