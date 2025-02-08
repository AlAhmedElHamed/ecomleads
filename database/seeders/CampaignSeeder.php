<?php

namespace Database\Seeders;

use App\Models\AdAccount;
use App\Models\Campaign;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    private array $platforms = ['facebook', 'instagram', 'tiktok', 'google'];
    private array $statuses = [true, false];

    public function run(): void
    {
        Team::with('members')->get()->each(function ($team) {
            // Get team owner
            $owner = $team->members()->where('team_members.role', 'owner')->first();
            if (!$owner) {
                return;
            }

            // Create ad accounts for each team
            $adAccount = AdAccount::create([
                'social_account_id' => 1, // We'll need to ensure this exists
                'user_id' => $owner->id,
                'team_id' => $team->id,
                'platform_account_id' => 'act_' . fake()->numberBetween(1000000000, 9999999999),
                'name' => 'Facebook Ads - ' . fake()->company(),
                'currency' => 'USD',
            ]);

            // Create 3-5 campaigns per ad account
            for ($i = 0; $i < fake()->numberBetween(3, 5); $i++) {
                Campaign::create([
                    'ad_account_id' => $adAccount->id,
                    'user_id' => $owner->id,
                    'team_id' => $team->id,
                    'name' => fake()->catchPhrase(),
                    'platform' => fake()->randomElement($this->platforms),
                    'status' => fake()->randomElement($this->statuses),
                    'objective' => fake()->randomElement(['LEAD_GENERATION', 'CONVERSIONS', 'LINK_CLICKS']),
                    'daily_budget' => fake()->randomFloat(2, 10, 1000),
                    'lifetime_budget' => fake()->randomFloat(2, 1000, 10000),
                    'start_time' => now(),
                    'end_time' => now()->addDays(30),
                    'settings' => json_encode([
                        'bid_strategy' => fake()->randomElement(['LOWEST_COST_WITH_BID_CAP', 'LOWEST_COST_WITHOUT_CAP']),
                        'optimization_goal' => fake()->randomElement(['LINK_CLICKS', 'LEAD_GENERATION', 'CONVERSIONS']),
                    ]),
                ]);
            }
        });
    }
}
