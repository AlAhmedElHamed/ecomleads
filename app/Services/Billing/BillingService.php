<?php

declare(strict_types=1);

namespace App\Services\Billing;

use App\Models\Team;
use App\Models\Invoice;
use App\Models\Budget;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;

class BillingService
{
    private const CACHE_TTL = 3600; // 1 hour
    private StripeClient $stripeClient;

    public function __construct(StripeClient $stripeClient)
    {
        $this->stripeClient = $stripeClient;
    }

    public function getBudgetAllocation(Team $team): Collection
    {
        return Cache::remember(
            "team:{$team->id}:budget",
            self::CACHE_TTL,
            fn () => Budget::where('team_id', $team->id)
                ->with(['category', 'allocations'])
                ->orderBy('created_at', 'desc')
                ->get()
        );
    }

    public function createBudget(Team $team, array $data): Budget
    {
        return DB::transaction(function () use ($team, $data) {
            $budget = Budget::create([
                'team_id' => $team->id,
                'category_id' => $data['category_id'],
                'amount' => $data['amount'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => $data['status'] ?? 'active',
                'settings' => $data['settings'] ?? [],
                'metadata' => $data['metadata'] ?? []
            ]);

            if (isset($data['allocations'])) {
                $this->createBudgetAllocations($budget, $data['allocations']);
            }

            Cache::tags(["team:{$team->id}:budget"])->flush();

            return $budget;
        });
    }

    public function updateBudget(Budget $budget, array $data): Budget
    {
        return DB::transaction(function () use ($budget, $data) {
            $budget->update([
                'amount' => $data['amount'] ?? $budget->amount,
                'start_date' => $data['start_date'] ?? $budget->start_date,
                'end_date' => $data['end_date'] ?? $budget->end_date,
                'status' => $data['status'] ?? $budget->status,
                'settings' => array_merge($budget->settings, $data['settings'] ?? []),
                'metadata' => array_merge($budget->metadata, $data['metadata'] ?? [])
            ]);

            if (isset($data['allocations'])) {
                $budget->allocations()->delete();
                $this->createBudgetAllocations($budget, $data['allocations']);
            }

            Cache::tags(["team:{$budget->team_id}:budget"])->flush();

            return $budget->fresh(['category', 'allocations']);
        });
    }

    public function getBillingHistory(Team $team): Collection
    {
        return Cache::remember(
            "team:{$team->id}:billing_history",
            self::CACHE_TTL,
            fn () => Invoice::where('team_id', $team->id)
                ->with(['subscription'])
                ->orderBy('created_at', 'desc')
                ->get()
        );
    }

    public function getInvoiceDetails(Invoice $invoice): array
    {
        return [
            'id' => $invoice->id,
            'number' => $invoice->number,
            'amount' => $invoice->amount,
            'currency' => $invoice->currency,
            'status' => $invoice->status,
            'billing_reason' => $invoice->billing_reason,
            'subscription' => $invoice->subscription,
            'period_start' => $invoice->period_start,
            'period_end' => $invoice->period_end,
            'created_at' => $invoice->created_at,
            'paid_at' => $invoice->paid_at,
            'payment_intent' => $invoice->payment_intent,
            'payment_method' => $invoice->payment_method,
            'metadata' => $invoice->metadata
        ];
    }

    public function getSubscriptionDetails(Team $team): ?array
    {
        $subscription = Cache::remember(
            "team:{$team->id}:subscription",
            self::CACHE_TTL,
            fn () => Subscription::where('team_id', $team->id)
                ->where('status', 'active')
                ->first()
        );

        if (!$subscription) {
            return null;
        }

        return [
            'id' => $subscription->id,
            'plan' => $subscription->plan,
            'status' => $subscription->status,
            'current_period_start' => $subscription->current_period_start,
            'current_period_end' => $subscription->current_period_end,
            'cancel_at_period_end' => $subscription->cancel_at_period_end,
            'canceled_at' => $subscription->canceled_at,
            'trial_end' => $subscription->trial_end,
            'quantity' => $subscription->quantity,
            'metadata' => $subscription->metadata
        ];
    }

    public function updateSubscription(Team $team, array $data): Subscription
    {
        return DB::transaction(function () use ($team, $data) {
            $subscription = Subscription::where('team_id', $team->id)
                ->where('status', 'active')
                ->firstOrFail();

            // Update Stripe subscription
            $stripeSubscription = $this->stripeClient->subscriptions->update(
                $subscription->stripe_id,
                [
                    'items' => [
                        [
                            'id' => $subscription->stripe_item_id,
                            'price' => $data['plan'],
                            'quantity' => $data['quantity'] ?? 1
                        ]
                    ],
                    'proration_behavior' => $data['proration_behavior'] ?? 'create_prorations',
                    'cancel_at_period_end' => $data['cancel_at_period_end'] ?? false,
                    'metadata' => $data['metadata'] ?? []
                ]
            );

            // Update local subscription
            $subscription->update([
                'plan' => $data['plan'],
                'quantity' => $data['quantity'] ?? 1,
                'current_period_end' => Carbon::createFromTimestamp($stripeSubscription->current_period_end),
                'cancel_at_period_end' => $stripeSubscription->cancel_at_period_end,
                'canceled_at' => $stripeSubscription->canceled_at ? Carbon::createFromTimestamp($stripeSubscription->canceled_at) : null,
                'metadata' => $data['metadata'] ?? []
            ]);

            Cache::tags(["team:{$team->id}:subscription"])->flush();

            return $subscription->fresh();
        });
    }

    public function cancelSubscription(Team $team, bool $atPeriodEnd = true): void
    {
        $subscription = Subscription::where('team_id', $team->id)
            ->where('status', 'active')
            ->firstOrFail();

        if ($atPeriodEnd) {
            $this->stripeClient->subscriptions->update($subscription->stripe_id, [
                'cancel_at_period_end' => true
            ]);

            $subscription->update([
                'cancel_at_period_end' => true,
                'canceled_at' => now()
            ]);
        } else {
            $this->stripeClient->subscriptions->cancel($subscription->stripe_id);

            $subscription->update([
                'status' => 'canceled',
                'canceled_at' => now()
            ]);
        }

        Cache::tags(["team:{$team->id}:subscription"])->flush();
    }

    private function createBudgetAllocations(Budget $budget, array $allocations): void
    {
        $budget->allocations()->createMany(
            collect($allocations)->map(fn ($allocation) => [
                'category' => $allocation['category'],
                'amount' => $allocation['amount'],
                'description' => $allocation['description'] ?? null,
                'metadata' => $allocation['metadata'] ?? []
            ])
        );
    }
}
