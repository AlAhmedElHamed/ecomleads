<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Creative;
use App\Models\CreativeVariant;
use App\Models\Lead;
use App\Models\MarketingCampaign;
use App\Models\AnalyticsReport;
use App\Models\OptimizationResult;
use Illuminate\Database\Seeder;

class AnalyticsSeeder extends Seeder
{
    public function run(): void
    {
        // Generate campaign performance reports
        $this->generateCampaignReports();

        // Generate creative performance reports
        $this->generateCreativeReports();

        // Generate lead quality reports
        $this->generateLeadReports();

        // Generate optimization results
        $this->generateOptimizationResults();
    }

    private function generateCampaignReports(): void
    {
        // Ad campaign reports
        Campaign::with('team')->get()->each(function ($campaign) {
            // Generate daily reports for the last 30 days
            for ($i = 0; $i < 30; $i++) {
                $date = now()->subDays($i);
                
                AnalyticsReport::create([
                    'type' => 'ad_campaign_performance',
                    'subject_type' => Campaign::class,
                    'subject_id' => $campaign->id,
                    'team_id' => $campaign->team_id,
                    'date' => $date,
                    'metrics' => [
                        'impressions' => fake()->numberBetween(1000, 10000),
                        'clicks' => fake()->numberBetween(50, 500),
                        'ctr' => fake()->randomFloat(2, 1, 5),
                        'spend' => fake()->randomFloat(2, 10, 100),
                        'cpc' => fake()->randomFloat(2, 0.5, 2),
                        'conversions' => fake()->numberBetween(5, 50),
                        'conversion_rate' => fake()->randomFloat(2, 1, 10),
                        'cost_per_conversion' => fake()->randomFloat(2, 5, 20),
                    ],
                    'dimensions' => [
                        'platform' => $campaign->platform,
                        'campaign_type' => $campaign->objective,
                        'ad_account_id' => $campaign->ad_account_id,
                    ],
                ]);
            }
        });

        // Marketing campaign reports
        MarketingCampaign::with('team')->get()->each(function ($campaign) {
            // Generate daily reports for the last 30 days
            for ($i = 0; $i < 30; $i++) {
                $date = now()->subDays($i);
                
                AnalyticsReport::create([
                    'type' => 'marketing_campaign_performance',
                    'subject_type' => MarketingCampaign::class,
                    'subject_id' => $campaign->id,
                    'team_id' => $campaign->team_id,
                    'date' => $date,
                    'metrics' => [
                        'total_spend' => fake()->randomFloat(2, 100, 1000),
                        'total_revenue' => fake()->randomFloat(2, 500, 5000),
                        'roi' => fake()->randomFloat(2, -20, 300),
                        'leads_generated' => fake()->numberBetween(10, 100),
                        'conversion_rate' => fake()->randomFloat(2, 1, 10),
                        'average_order_value' => fake()->randomFloat(2, 50, 200),
                    ],
                    'dimensions' => [
                        'status' => $campaign->status,
                        'budget' => $campaign->budget,
                    ],
                ]);
            }
        });
    }

    private function generateCreativeReports(): void
    {
        Creative::with(['variants', 'campaign.team'])->get()->each(function ($creative) {
            // Generate reports for each creative and its variants
            $variants = $creative->variants;
            
            // Generate daily reports for the last 30 days
            for ($i = 0; $i < 30; $i++) {
                $date = now()->subDays($i);
                
                // Creative level report
                AnalyticsReport::create([
                    'type' => 'creative_performance',
                    'subject_type' => Creative::class,
                    'subject_id' => $creative->id,
                    'team_id' => $creative->campaign->team_id,
                    'date' => $date,
                    'metrics' => [
                        'impressions' => fake()->numberBetween(500, 5000),
                        'clicks' => fake()->numberBetween(25, 250),
                        'ctr' => fake()->randomFloat(2, 1, 5),
                        'engagement_rate' => fake()->randomFloat(2, 1, 10),
                        'video_views' => $creative->type === 'video' ? fake()->numberBetween(100, 1000) : null,
                        'video_completion_rate' => $creative->type === 'video' ? fake()->randomFloat(2, 50, 90) : null,
                    ],
                    'dimensions' => [
                        'creative_type' => $creative->type,
                        'platform' => $creative->platform,
                        'campaign_id' => $creative->campaign_id,
                    ],
                ]);

                // Variant level reports
                $variants->each(function ($variant) use ($date, $creative) {
                    AnalyticsReport::create([
                        'type' => 'variant_performance',
                        'subject_type' => CreativeVariant::class,
                        'subject_id' => $variant->id,
                        'team_id' => $creative->campaign->team_id,
                        'date' => $date,
                        'metrics' => [
                            'impressions' => fake()->numberBetween(100, 1000),
                            'clicks' => fake()->numberBetween(5, 50),
                            'ctr' => fake()->randomFloat(2, 1, 5),
                            'engagement_rate' => fake()->randomFloat(2, 1, 10),
                            'conversion_rate' => fake()->randomFloat(2, 1, 5),
                        ],
                        'dimensions' => [
                            'variant_type' => $variant->type,
                            'creative_id' => $creative->id,
                        ],
                    ]);
                });
            }
        });
    }

    private function generateLeadReports(): void
    {
        Lead::with('team')->get()->each(function ($lead) {
            // Generate daily reports for the last 30 days
            for ($i = 0; $i < 30; $i++) {
                $date = now()->subDays($i);
                
                AnalyticsReport::create([
                    'type' => 'lead_quality',
                    'subject_type' => Lead::class,
                    'subject_id' => $lead->id,
                    'team_id' => $lead->team_id,
                    'date' => $date,
                    'metrics' => [
                        'score' => fake()->randomFloat(2, 0, 100),
                        'engagement_level' => fake()->randomElement(['low', 'medium', 'high']),
                        'response_time_minutes' => fake()->numberBetween(1, 120),
                        'conversion_probability' => fake()->randomFloat(2, 0, 100),
                    ],
                    'dimensions' => [
                        'source' => $lead->source,
                        'status' => $lead->status,
                        'campaign_id' => $lead->campaign_id,
                    ],
                ]);
            }
        });
    }

    private function generateOptimizationResults(): void
    {
        Campaign::with('team')->get()->each(function ($campaign) {
            if (!$campaign->daily_budget) {
                return;
            }

            for ($i = 0; $i < 30; $i++) {
                $date = now()->subDays($i);
                
                OptimizationResult::create([
                    'campaign_id' => $campaign->id,
                    'team_id' => $campaign->team_id,
                    'date' => $date,
                    'type' => 'budget_optimization',
                    'results' => [
                        'original_budget' => $campaign->daily_budget,
                        'recommended_budget' => $campaign->daily_budget * fake()->randomFloat(2, 0.8, 1.2),
                        'expected_improvement' => fake()->randomFloat(2, 5, 25),
                        'confidence_score' => fake()->randomFloat(2, 60, 95),
                    ],
                    'metadata' => [
                        'analysis_period' => '30d',
                        'factors' => [
                            'historical_performance',
                            'market_trends',
                            'competition_level',
                        ],
                    ],
                ]);
            }
        });
    }
}
