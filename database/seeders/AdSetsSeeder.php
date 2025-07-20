<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\Campaign;
use App\Models\AdSet;
use App\Models\Creative;
use Illuminate\Database\Seeder;

class AdSetsSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $campaigns = Campaign::all();
        $creatives = Creative::all();

        $platforms = ['facebook', 'instagram', 'tiktok', 'snapchat'];
        $objectives = ['awareness', 'consideration', 'conversion'];
        $bidStrategies = ['lowest_cost', 'cost_cap', 'bid_cap'];
        $optimizationGoals = ['link_clicks', 'landing_page_views', 'purchase'];

        foreach ($teams as $team) {
            foreach ($campaigns->where('team_id', $team->id) as $campaign) {
                // Create 2-3 ad sets per campaign
                for ($i = 0; $i < rand(2, 3); $i++) {
                    $platform = $platforms[array_rand($platforms)];
                    $adSet = AdSet::create([
                        'team_id' => $team->id,
                        'campaign_id' => $campaign->id,
                        'name' => sprintf("Ad Set %d - %s", ($i + 1), $campaign->name),
                        'platform' => $platform,
                        'status' => ['active', 'paused'][array_rand([0,1])],
                        'objective' => $objectives[array_rand($objectives)],
                        'daily_budget' => rand(20, 100),
                        'lifetime_budget' => rand(500, 2000),
                        'bid_strategy' => $bidStrategies[array_rand($bidStrategies)],
                        'bid_amount' => rand(1, 10),
                        'optimization_goal' => $optimizationGoals[array_rand($optimizationGoals)],
                        'targeting' => [
                            'age_min' => rand(18, 25),
                            'age_max' => rand(35, 65),
                            'genders' => ['all', 'male', 'female'][array_rand([0,1,2])],
                            'locations' => $this->getRandomLocations(),
                            'interests' => $this->getRandomInterests(),
                            'languages' => ['en', 'ar', 'fr'][array_rand([0,1,2])],
                        ],
                        'schedule' => [
                            'start_time' => now()->addDays(rand(1, 5))->toDateTimeString(),
                            'end_time' => now()->addDays(rand(30, 60))->toDateTimeString(),
                        ],
                        'attribution_specs' => [
                            'window' => ['1d_click', '7d_click', '28d_click'][array_rand([0,1,2])],
                        ],
                    ]);

                    // Attach random creatives to ad set
                    $adSet->creatives()->attach(
                        $creatives->where('team_id', $team->id)
                            ->where('platform', $platform)
                            ->random(rand(1, 3))
                            ->pluck('id')
                            ->toArray()
                    );
                }
            }
        }
    }

    private function getRandomLocations(): array
    {
        $countries = [
            ['id' => 'US', 'name' => 'United States'],
            ['id' => 'GB', 'name' => 'United Kingdom'],
            ['id' => 'CA', 'name' => 'Canada'],
            ['id' => 'AU', 'name' => 'Australia'],
            ['id' => 'AE', 'name' => 'United Arab Emirates'],
            ['id' => 'SA', 'name' => 'Saudi Arabia'],
        ];

        return array_slice($countries, 0, rand(1, 3));
    }

    private function getRandomInterests(): array
    {
        $interests = [
            'Shopping and fashion',
            'Technology',
            'Travel',
            'Fitness and wellness',
            'Food and dining',
            'Entertainment',
            'Business',
            'Sports',
        ];

        return array_slice($interests, 0, rand(2, 4));
    }
}
