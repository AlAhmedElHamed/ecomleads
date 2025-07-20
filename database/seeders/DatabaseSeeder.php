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
use Database\Seeders\SupportTicketSeeder;
use Database\Seeders\BrandAssetsSeeder;
use Database\Seeders\ABTestingSeeder;
use Database\Seeders\AdSetsSeeder;
use Database\Seeders\BudgetSeeder;
use Database\Seeders\CreativeTemplatesSeeder;
use Database\Seeders\LeadFormsSeeder;
use Database\Seeders\ReportsSeeder;
use Database\Seeders\SchedulesSeeder;
use Database\Seeders\ThemeSeeder;
use Database\Seeders\UserActivitySeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Core system seeders
            SubscriptionPlanSeeder::class,
            SecuritySettingsSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            AdminRoleSeeder::class,
            TeamSeeder::class,

            // Feature seeders
            BrandAssetsSeeder::class,
            CreativeTemplatesSeeder::class,
            CampaignSeeder::class,
            CreativeSeeder::class,
            AdSetsSeeder::class,
            BudgetSeeder::class,
            LeadSeeder::class,
            LeadFormsSeeder::class,
            ABTestingSeeder::class,
            SocialAccountSeeder::class,
            NotificationSeeder::class,
            PaymentSeeder::class,
            AnalyticsSeeder::class,
            SupportTicketSeeder::class,
            ReportsSeeder::class,
            SchedulesSeeder::class,
            ThemeSeeder::class,
            UserActivitySeeder::class,
        ]);

        // Only run TestDataSeeder if we're in a testing environment
        if (app()->environment('testing')) {
            $this->call(TestDataSeeder::class);
        }
    }
}
