<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;
use App\Models\Campaign;
use App\Models\User;
use App\Models\AdAccount;
use App\Models\SocialAccount;

class TestDataSeeder extends Seeder
{
    public function run()
    {
        // Create test user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create test social account
        $socialAccount = SocialAccount::create([
            'user_id' => $user->id,
            'platform' => 'facebook',
            'platform_id' => '123456789',
            'access_token' => 'test_access_token',
            'refresh_token' => 'test_refresh_token',
            'token_expires_at' => now()->addDays(60),
            'name' => 'Test Facebook Account',
            'email' => 'test@facebook.com',
            'status' => true,
        ]);

        // Create test ad account
        $adAccount = AdAccount::create([
            'user_id' => $user->id,
            'social_account_id' => $socialAccount->id,
            'platform_account_id' => 'act_123456789',
            'name' => 'Test Ad Account',
            'currency' => 'USD',
            'timezone' => 'UTC',
            'status' => true,
            'balance' => 10000.00,
        ]);

        // Create test campaigns
        $campaign1 = Campaign::create([
            'user_id' => $user->id,
            'ad_account_id' => $adAccount->id,
            'platform_campaign_id' => '123456789_1',
            'name' => 'Summer Sale 2025',
            'objective' => 'LEAD_GENERATION',
            'status' => true,
            'daily_budget' => 1000,
            'lifetime_budget' => 90000,
            'start_time' => now(),
            'end_time' => now()->addMonths(3),
            'buying_type' => 'AUCTION',
            'bid_strategy' => 'LOWEST_COST_WITH_BID_CAP',
        ]);

        $campaign2 = Campaign::create([
            'user_id' => $user->id,
            'ad_account_id' => $adAccount->id,
            'platform_campaign_id' => '123456789_2',
            'name' => 'Winter Promotion',
            'objective' => 'LEAD_GENERATION',
            'status' => false,
            'daily_budget' => 1500,
            'lifetime_budget' => 135000,
            'start_time' => now()->addMonths(6),
            'end_time' => now()->addMonths(9),
            'buying_type' => 'AUCTION',
            'bid_strategy' => 'LOWEST_COST_WITH_BID_CAP',
        ]);

        $campaign3 = Campaign::create([
            'user_id' => $user->id,
            'ad_account_id' => $adAccount->id,
            'platform_campaign_id' => '123456789_3',
            'name' => 'Spring Event',
            'objective' => 'LEAD_GENERATION',
            'status' => true,
            'daily_budget' => 2000,
            'lifetime_budget' => 60000,
            'start_time' => now()->addMonths(3),
            'end_time' => now()->addMonths(4),
            'buying_type' => 'AUCTION',
            'bid_strategy' => 'LOWEST_COST_WITH_BID_CAP',
        ]);

        // Create test leads
        Lead::create([
            'user_id' => $user->id,
            'campaign_id' => $campaign1->id,
            'platform_lead_id' => '123456789_1',
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'company' => 'ABC Corp',
            'source' => 'facebook',
            'status' => 'new',
            'form_data' => json_encode([
                'first_name' => 'John',
                'last_name' => 'Doe',
                'job_title' => 'CEO',
            ]),
        ]);

        Lead::create([
            'user_id' => $user->id,
            'campaign_id' => $campaign2->id,
            'platform_lead_id' => '123456789_2',
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '0987654321',
            'company' => 'XYZ Inc',
            'source' => 'facebook',
            'status' => 'new',
            'form_data' => json_encode([
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'job_title' => 'CTO',
            ]),
        ]);

        Lead::create([
            'user_id' => $user->id,
            'campaign_id' => $campaign3->id,
            'platform_lead_id' => '123456789_3',
            'name' => 'Bob Wilson',
            'email' => 'bob@example.com',
            'phone' => '5555555555',
            'company' => 'Tech Corp',
            'source' => 'facebook',
            'status' => 'new',
            'form_data' => json_encode([
                'first_name' => 'Bob',
                'last_name' => 'Wilson',
                'job_title' => 'CTO',
            ]),
        ]);
    }
}
