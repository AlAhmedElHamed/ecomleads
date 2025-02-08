<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter Plan',
                'slug' => 'starter',
                'monthly_price' => 49.99,
                'annual_price' => 499.99,
                'features' => [
                    'Single e-commerce platform integration',
                    'Basic ad platform integrations (Facebook & Instagram)',
                    'Up to 10 products in feed',
                    'Basic analytics dashboard',
                    'Single user account',
                    'Email support',
                    'Standard TALL stack features',
                ],
                'is_active' => true,
                'is_custom' => false,
            ],
            [
                'name' => 'Growth Plan',
                'slug' => 'growth',
                'monthly_price' => 99.99,
                'annual_price' => 999.99,
                'features' => [
                    'All Starter features',
                    'Multiple e-commerce platform integrations',
                    'Additional ad platforms (TikTok, Snapchat)',
                    'Up to 100 products in feed',
                    'Advanced analytics with exports',
                    'Up to 5 team members',
                    'Priority email & chat support',
                    'Basic automation features',
                    'Advanced TALL components',
                ],
                'is_active' => true,
                'is_custom' => false,
            ],
            [
                'name' => 'Professional Plan',
                'slug' => 'professional',
                'monthly_price' => 199.99,
                'annual_price' => 1999.99,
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
                    'Custom Livewire components',
                ],
                'is_active' => true,
                'is_custom' => false,
            ],
            [
                'name' => 'Enterprise Plan',
                'slug' => 'enterprise',
                'monthly_price' => 0,
                'annual_price' => 0,
                'features' => [
                    'All Professional features',
                    'Unlimited products',
                    'Custom integrations',
                    'White-label options',
                    'Advanced security features',
                    'Unlimited team members',
                    'Custom development solutions',
                    'Dedicated infrastructure',
                ],
                'is_active' => true,
                'is_custom' => true,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::create($plan);
        }
    }
}
