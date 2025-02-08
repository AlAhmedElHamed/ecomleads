<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Refund;
use App\Models\SubscriptionPlan;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    private array $paymentMethods = [
        'credit_card' => [
            'visa' => [
                'type' => 'credit_card',
                'brand' => 'visa',
                'last4' => '4242',
                'exp_month' => 12,
                'exp_year' => 2025,
            ],
            'mastercard' => [
                'type' => 'credit_card',
                'brand' => 'mastercard',
                'last4' => '4444',
                'exp_month' => 11,
                'exp_year' => 2024,
            ],
        ],
        'digital_wallet' => [
            'apple_pay' => [
                'type' => 'digital_wallet',
                'provider' => 'apple_pay',
                'email' => 'user@example.com',
            ],
            'google_pay' => [
                'type' => 'digital_wallet',
                'provider' => 'google_pay',
                'email' => 'user@example.com',
            ],
        ],
    ];

    public function run(): void
    {
        Team::where('name', 'not like', 'Support Team')->get()->each(function ($team) {
            // Create payment methods for each team
            $this->createPaymentMethods($team);

            // Create payments for each campaign
            $this->createCampaignPayments($team);

            // Create platform subscription payments
            $this->createSubscriptionPayments($team);

            // Create some refunds
            $this->createRefunds($team);
        });
    }

    private function createPaymentMethods(Team $team): void
    {
        // Create credit card payment methods
        foreach ($this->paymentMethods['credit_card'] as $method) {
            PaymentMethod::create(array_merge($method, [
                'team_id' => $team->id,
                'is_default' => $method['brand'] === 'visa',
                'metadata' => [
                    'billing_address' => [
                        'street' => fake()->streetAddress(),
                        'city' => fake()->city(),
                        'state' => fake()->stateAbbr(),
                        'postal_code' => fake()->postcode(),
                        'country' => 'US',
                    ],
                ],
            ]));
        }

        // Create digital wallet payment methods
        foreach ($this->paymentMethods['digital_wallet'] as $method) {
            PaymentMethod::create(array_merge($method, [
                'team_id' => $team->id,
                'is_default' => false,
                'metadata' => [
                    'device_type' => fake()->randomElement(['ios', 'android']),
                    'last_used' => now()->subDays(rand(1, 30)),
                ],
            ]));
        }
    }

    private function createCampaignPayments(Team $team): void
    {
        $campaigns = Campaign::where('team_id', $team->id)->get();
        $paymentMethods = PaymentMethod::where('team_id', $team->id)->get();

        $campaigns->each(function ($campaign) use ($team, $paymentMethods) {
            // Create initial campaign setup payment
            Payment::create([
                'team_id' => $team->id,
                'payment_method_id' => $paymentMethods->random()->id,
                'amount' => $campaign->daily_budget * 30, // Monthly budget
                'currency' => 'USD',
                'status' => 'completed',
                'type' => 'campaign_budget',
                'payment_type' => 'one_time',
                'description' => "Campaign budget payment for {$campaign->name}",
                'payable_type' => Campaign::class,
                'payable_id' => $campaign->id,
                'metadata' => [
                    'campaign_id' => $campaign->id,
                    'payment_period' => 'monthly',
                    'campaign_objective' => $campaign->objective,
                ],
            ]);
        });
    }

    private function createSubscriptionPayments(Team $team): void
    {
        $plans = SubscriptionPlan::all();
        if ($plans->isEmpty()) {
            return;
        }

        $paymentMethods = PaymentMethod::where('team_id', $team->id)->get();
        $plan = $plans->random();

        // Create subscription payment
        Payment::create([
            'team_id' => $team->id,
            'payment_method_id' => $paymentMethods->where('type', 'credit_card')->first()->id,
            'amount' => $plan->monthly_price,
            'currency' => 'USD',
            'status' => 'completed',
            'type' => 'subscription',
            'description' => "Monthly subscription payment for {$plan->name}",
            'payable_type' => SubscriptionPlan::class,
            'payable_id' => $plan->id,
            'metadata' => [
                'plan_id' => $plan->id,
                'plan_name' => $plan->name,
                'billing_period' => 'monthly',
                'features' => $plan->features,
            ],
        ]);
    }

    private function createRefunds(Team $team): void
    {
        $payments = Payment::where('team_id', $team->id)
            ->where('status', 'completed')
            ->get();

        // Refund about 10% of payments
        $paymentsToRefund = $payments->random((int) ceil($payments->count() * 0.1));

        foreach ($paymentsToRefund as $payment) {
            $refundAmount = fake()->randomFloat(2, $payment->amount * 0.1, $payment->amount);

            Refund::create([
                'payment_id' => $payment->id,
                'team_id' => $team->id,
                'amount' => $refundAmount,
                'currency' => $payment->currency,
                'status' => 'completed',
                'reason' => fake()->randomElement([
                    'customer_request',
                    'duplicate_charge',
                    'fraudulent_charge',
                    'service_issue',
                ]),
                'metadata' => [
                    'original_payment_id' => $payment->id,
                    'original_payment_amount' => $payment->amount,
                    'refund_percentage' => $payment->amount > 0 ? round(($refundAmount / $payment->amount) * 100, 2) : 0,
                ],
            ]);

            // Update original payment
            $payment->update([
                'refunded_amount' => $refundAmount,
                'metadata' => array_merge($payment->metadata, [
                    'refund_id' => $payment->id,
                    'refund_date' => now(),
                ]),
            ]);
        }
    }
}
