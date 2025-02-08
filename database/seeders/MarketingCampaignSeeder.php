<?php

namespace Database\Seeders;

use App\Models\MarketingCampaign;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MarketingCampaignSeeder extends Seeder
{
    public function run(): void
    {
        $team = Team::first();
        $user = User::first();

        $campaigns = [
            [
                'name' => 'Summer Sale Campaign',
                'description' => 'Promote summer collection with special discounts and offers',
                'status' => 'active',
                'start_date' => now(),
                'end_date' => now()->addMonths(2),
                'budget' => 5000.00,
                'target_audience' => 'Young adults aged 18-35 interested in fashion and online shopping',
                'success_metrics' => 'Achieve 20% increase in sales, 30% increase in website traffic'
            ],
            [
                'name' => 'Back to School',
                'description' => 'Back to school promotion targeting parents and students',
                'status' => 'draft',
                'start_date' => now()->addMonths(1),
                'end_date' => now()->addMonths(2),
                'budget' => 3000.00,
                'target_audience' => 'Parents with school-age children and college students',
                'success_metrics' => 'Increase school supplies sales by 25%, grow email list by 10%'
            ],
            [
                'name' => 'Holiday Season Special',
                'description' => 'End of year holiday promotion with gift guides and special offers',
                'status' => 'paused',
                'start_date' => now()->addMonths(3),
                'end_date' => now()->addMonths(4),
                'budget' => 10000.00,
                'target_audience' => 'Holiday shoppers, gift buyers, and deal seekers',
                'success_metrics' => 'Double Q4 sales compared to previous year, 50% increase in gift card sales'
            ],
            [
                'name' => 'Spring Collection Launch',
                'description' => 'New collection launch with influencer partnerships',
                'status' => 'completed',
                'start_date' => now()->subMonths(2),
                'end_date' => now()->subMonths(1),
                'budget' => 7500.00,
                'target_audience' => 'Fashion-forward customers, social media followers',
                'success_metrics' => 'Sell 70% of new collection within first month, reach 1M social impressions'
            ]
        ];

        foreach ($campaigns as $campaignData) {
            MarketingCampaign::create([
                'team_id' => $team->id,
                'created_by' => $user->id,
                'name' => $campaignData['name'],
                'description' => $campaignData['description'],
                'status' => $campaignData['status'],
                'start_date' => $campaignData['start_date'],
                'end_date' => $campaignData['end_date'],
                'budget' => $campaignData['budget'],
                'target_audience' => $campaignData['target_audience'],
                'success_metrics' => $campaignData['success_metrics']
            ]);
        }
    }
}
