<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Team;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        Team::all()->each(function ($team) {
            $this->createPaymentMethods($team);
            $this->createSubscriptionPayments($team);
        });
    }

    protected function createPaymentMethods(Team $team): void
    {
        PaymentMethod::create([
            'team_id' => $team->id,
            'type' => 'credit_card',
            'provider' => 'stripe',
            'last_four' => '4242',
            'expiry_month' => 12,
            'expiry_year' => 2025,
            'is_default' => true,
            'card_type' => 'visa',
            'holder_name' => 'John Doe'
        ]);
    }

    protected function createSubscriptionPayments(Team $team): void
    {
        $paymentMethod = $team->paymentMethods()->first();

        if (!$paymentMethod) {
            return;
        }

        Payment::create([
            'team_id' => $team->id,
            'payment_method_id' => $paymentMethod->id,
            'amount' => 199.99,
            'currency' => 'USD',
            'status' => 'completed',
            'transaction_id' => 'txn_' . uniqid(),
            'metadata' => [
                'plan_id' => 3,
                'plan_name' => 'Professional Plan',
                'billing_period' => 'monthly',
                'features' => [
                    'All Growth features',
                    'All ad platform integrations (including Google Ads)',
                    'Up to 1,000 products in feed',
                    'Advanced automation',
                    'Custom audience features',
                    'AI-powered optimization',
                    'Up to 15 team members',
                    'Priority support with dedicated manager',
                    'API access',
                    'Custom Livewire components'
                ]
            ]
        ]);
    }
}
