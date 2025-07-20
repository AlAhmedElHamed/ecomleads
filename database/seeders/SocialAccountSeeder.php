<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SocialAccount;
use Illuminate\Database\Seeder;

class SocialAccountSeeder extends Seeder
{
    public function run(): void
    {
        // Get users with team owner or marketing manager roles
        $users = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['team-owner', 'marketing-manager']);
        })->get();

        foreach ($users as $user) {
            // Get user's current team
            $team = $user->currentTeam;
            if (!$team) continue;

            // Create Facebook account
            SocialAccount::create([
                'user_id' => $user->id,
                'team_id' => $team->id,
                'platform' => 'facebook',
                'platform_id' => fake()->uuid(),
                'access_token' => fake()->sha256(),
                'refresh_token' => fake()->sha256(),
                'token_expires_at' => now()->addDays(60),
                'name' => fake()->company(),
                'email' => fake()->companyEmail(),
                'avatar' => fake()->imageUrl(100, 100, 'business'),
                'status' => 'active',
                'metadata' => [
                    'business_id' => fake()->uuid(),
                    'ad_account_id' => fake()->uuid(),
                    'page_id' => fake()->uuid(),
                ]
            ]);

            // Create Instagram account
            SocialAccount::create([
                'user_id' => $user->id,
                'team_id' => $team->id,
                'platform' => 'instagram',
                'platform_id' => fake()->uuid(),
                'access_token' => fake()->sha256(),
                'refresh_token' => fake()->sha256(),
                'token_expires_at' => now()->addDays(60),
                'name' => fake()->company() . ' Instagram',
                'email' => fake()->companyEmail(),
                'avatar' => fake()->imageUrl(100, 100, 'business'),
                'status' => 'active',
                'metadata' => [
                    'business_id' => fake()->uuid(),
                    'account_id' => fake()->uuid(),
                ]
            ]);

            // Create LinkedIn account
            SocialAccount::create([
                'user_id' => $user->id,
                'team_id' => $team->id,
                'platform' => 'linkedin',
                'platform_id' => fake()->uuid(),
                'access_token' => fake()->sha256(),
                'refresh_token' => fake()->sha256(),
                'token_expires_at' => now()->addDays(60),
                'name' => fake()->company() . ' LinkedIn',
                'email' => fake()->companyEmail(),
                'avatar' => fake()->imageUrl(100, 100, 'business'),
                'status' => 'active',
                'metadata' => [
                    'organization_id' => fake()->uuid(),
                    'company_id' => fake()->uuid(),
                ]
            ]);

            // Create TikTok account
            SocialAccount::create([
                'user_id' => $user->id,
                'team_id' => $team->id,
                'platform' => 'tiktok',
                'platform_id' => fake()->uuid(),
                'access_token' => fake()->sha256(),
                'refresh_token' => fake()->sha256(),
                'token_expires_at' => now()->addDays(60),
                'name' => fake()->company() . ' TikTok',
                'email' => fake()->companyEmail(),
                'avatar' => fake()->imageUrl(100, 100, 'business'),
                'status' => 'active',
                'metadata' => [
                    'advertiser_id' => fake()->uuid(),
                    'business_center_id' => fake()->uuid(),
                ]
            ]);

        }
    }
}
