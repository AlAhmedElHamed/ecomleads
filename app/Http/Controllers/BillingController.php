<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Billing\UpdateSubscriptionRequest;
use App\Services\Billing\BillingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    private BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function billingHistory(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $history = $this->billingService->getBillingHistory($team);

        return response()->json([
            'invoices' => $history,
            'total_billed' => $history->sum('amount'),
            'billing_period' => [
                'start' => $history->min('period_start'),
                'end' => $history->max('period_end')
            ]
        ]);
    }

    public function invoiceDetails(string $invoiceId): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $invoice = $team->invoices()->findOrFail($invoiceId);
        
        return response()->json(
            $this->billingService->getInvoiceDetails($invoice)
        );
    }

    public function downloadInvoice(string $invoiceId): mixed
    {
        $team = Auth::user()->currentTeam;
        $invoice = $team->invoices()->findOrFail($invoiceId);

        return $invoice->downloadPdf();
    }

    public function subscriptionDetails(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $subscription = $this->billingService->getSubscriptionDetails($team);

        if (!$subscription) {
            return response()->json(['message' => 'No active subscription found'], 404);
        }

        return response()->json($subscription);
    }

    public function updateSubscription(UpdateSubscriptionRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $subscription = $this->billingService->updateSubscription($team, $request->validated());

        return response()->json($subscription);
    }

    public function cancelSubscription(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $this->billingService->cancelSubscription($team);

        return response()->json(['message' => 'Subscription canceled successfully']);
    }

    public function resumeSubscription(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $subscription = $team->subscription();

        if (!$subscription || !$subscription->onGracePeriod()) {
            return response()->json(['message' => 'Subscription cannot be resumed'], 400);
        }

        $subscription->resume();

        return response()->json(['message' => 'Subscription resumed successfully']);
    }

    public function paymentMethods(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $defaultMethod = $team->defaultPaymentMethod();
        $methods = $team->paymentMethods();

        return response()->json([
            'default_method' => $defaultMethod ? [
                'id' => $defaultMethod->id,
                'brand' => $defaultMethod->card->brand,
                'last4' => $defaultMethod->card->last4,
                'exp_month' => $defaultMethod->card->exp_month,
                'exp_year' => $defaultMethod->card->exp_year
            ] : null,
            'methods' => $methods->map(fn($method) => [
                'id' => $method->id,
                'brand' => $method->card->brand,
                'last4' => $method->card->last4,
                'exp_month' => $method->card->exp_month,
                'exp_year' => $method->card->exp_year,
                'is_default' => $defaultMethod && $method->id === $defaultMethod->id
            ])
        ]);
    }

    public function updateDefaultPaymentMethod(string $paymentMethodId): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $team->updateDefaultPaymentMethod($paymentMethodId);

        return response()->json(['message' => 'Default payment method updated successfully']);
    }

    public function removePaymentMethod(string $paymentMethodId): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $team->removePaymentMethod($paymentMethodId);

        return response()->json(['message' => 'Payment method removed successfully']);
    }
}
