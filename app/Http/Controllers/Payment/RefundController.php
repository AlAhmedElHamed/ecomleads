<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Refund;
use App\Services\Payment\RefundService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RefundController extends Controller
{
    public function __construct(
        protected RefundService $refundService
    ) {}

    public function request(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'amount' => ['nullable', 'numeric', 'min:0.01', 'max:' . $payment->amount],
            'reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $refund = $this->refundService->request($payment, $data, $request->user());
            return response()->json($refund->load('requester'));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function approve(Request $request, Refund $refund)
    {
        try {
            $refund = $this->refundService->approve($refund, $request->user());
            return response()->json($refund->load(['requester', 'approver']));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function reject(Request $request, Refund $refund)
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        try {
            $refund = $this->refundService->reject($refund, $request->user(), $data['reason']);
            return response()->json($refund->load(['requester', 'approver']));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function process(Request $request, Refund $refund)
    {
        try {
            $refund = $this->refundService->process($refund);
            return response()->json($refund->load(['requester', 'approver', 'payment']));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function index(Request $request)
    {
        $query = Refund::query()
            ->with(['payment', 'requester', 'approver'])
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->filled('payment_id'), function ($q) use ($request) {
                $q->where('payment_id', $request->payment_id);
            })
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            });

        return response()->json($query->paginate($request->per_page ?? 15));
    }

    public function show(Refund $refund)
    {
        return response()->json($refund->load(['payment', 'requester', 'approver']));
    }
}
