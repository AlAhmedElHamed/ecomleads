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
            // Create Facebook account
            SocialAccount::create([
                'user_id' => $user->id,
                'platform' => 'facebook',
                'token' => fake()->sha256(),
                'platform_user_id' => fake()->uuid(),
                'platform_user_name' => fake()->userName(),
                'status' => 'active',
                'expires_at' => now()->addDays(60),
            ]);

            // Create Instagram account
            SocialAccount::create([
                'user_id' => $user->id,
                'platform' => 'instagram',
                'token' => fake()->sha256(),
                'platform_user_id' => fake()->uuid(),
                'platform_user_name' => fake()->userName(),
                'status' => 'active',
                'expires_at' => now()->addDays(60),
            ]);

            // Create TikTok account for some users
            if (fake()->boolean(70)) {
                SocialAccount::create([
                    'user_id' => $user->id,
                    'platform' => 'tiktok',
                    'token' => fake()->sha256(),
                    'platform_user_id' => fake()->uuid(),
                    'platform_user_name' => fake()->userName(),
                    'status' => 'active',
                    'expires_at' => now()->addDays(60),
                ]);
            }
        }
    }
}
