<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TeamSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\LeadSeeder;
use Database\Seeders\CreativeSeeder;
use Database\Seeders\AnalyticsSeeder;
use Database\Seeders\CampaignSeeder;
use Database\Seeders\PaymentSeeder;
use Database\Seeders\TestDataSeeder;
use Database\Seeders\SocialAccountSeeder;
use Database\Seeders\MarketingCampaignSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            TeamSeeder::class,
            SocialAccountSeeder::class,
            CampaignSeeder::class,
            MarketingCampaignSeeder::class,
            CreativeSeeder::class,
            LeadSeeder::class,
            AnalyticsSeeder::class,
            PaymentSeeder::class,
        ]);

        // Only run TestDataSeeder if we're in a testing environment
        if (app()->environment('testing')) {
            $this->call(TestDataSeeder::class);
        }
    }
}
