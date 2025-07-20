<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\Campaign;
use App\Models\ABTest;
use App\Models\ABTestVariant;
use Illuminate\Database\Seeder;

class ABTestingSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $campaigns = Campaign::all();

        $testTypes = ['headline', 'image', 'cta', 'audience', 'placement'];
        $metrics = ['clicks', 'conversions', 'engagement', 'reach'];

        foreach ($teams as $team) {
            foreach ($campaigns->where('team_id', $team->id)->take(3) as $campaign) {
                // Create A/B test
                $test = ABTest::create([
                    'team_id' => $team->id,
                    'campaign_id' => $campaign->id,
                    'name' => "Test: {$campaign->name}",
                    'type' => $testTypes[array_rand($testTypes)],
                    'status' => ['active', 'completed', 'paused'][array_rand([0,1,2])],
                    'metric' => $metrics[array_rand($metrics)],
                    'start_date' => now(),
                    'end_date' => now()->addDays(rand(7, 30)),
                    'confidence_level' => rand(90, 99),
                    'min_sample_size' => rand(1000, 5000),
                ]);

                // Create variants
                $variants = ['A', 'B'];
                foreach ($variants as $variant) {
                    ABTestVariant::create([
                        'ab_test_id' => $test->id,
                        'name' => "Variant {$variant}",
                        'description' => "Test variant {$variant} for {$test->type}",
                        'content' => $this->getVariantContent($test->type),
                        'impressions' => rand(5000, 20000),
                        'clicks' => rand(100, 1000),
                        'conversions' => rand(10, 100),
                        'spend' => rand(100, 1000),
                        'revenue' => rand(200, 2000),
                    ]);
                }
            }
        }
    }

    private function getVariantContent(string $type): array
    {
        return match($type) {
            'headline' => [
                'text' => ['Limited Time Offer!', 'Exclusive Deal Inside'][array_rand([0,1])],
                'font' => 'Inter',
                'size' => '24px',
            ],
            'image' => [
                'url' => 'path/to/image.jpg',
                'alt' => 'Product Image',
                'dimensions' => '1200x628',
            ],
            'cta' => [
                'text' => ['Shop Now', 'Learn More'][array_rand([0,1])],
                'color' => '#FF4444',
                'size' => '16px',
            ],
            'audience' => [
                'age_range' => ['18-24', '25-34'][array_rand([0,1])],
                'interests' => ['Fashion', 'Technology'][array_rand([0,1])],
                'location' => ['US', 'UK'][array_rand([0,1])],
            ],
            'placement' => [
                'platform' => ['facebook', 'instagram'][array_rand([0,1])],
                'position' => ['feed', 'stories'][array_rand([0,1])],
                'device' => ['mobile', 'desktop'][array_rand([0,1])],
            ],
            default => [],
        };
    }
}
