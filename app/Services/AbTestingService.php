<?php

namespace App\Services;

use App\Models\AbTest;
use App\Models\AbTestVariant;
use App\Models\AbTestSegment;
use App\Models\User;
use Illuminate\Support\Collection;

class AbTestingService
{
    public function createTest(array $data): AbTest
    {
        $test = AbTest::create([
            'team_id' => $data['team_id'],
            'user_id' => auth()->id(),
            'name' => $data['name'],
            'type' => $data['type'],
            'config' => $data['config'] ?? [],
            'metrics' => $data['metrics'] ?? [],
            'status' => 'draft',
            'control_variant' => 'A',
            'test_variant' => 'B'
        ]);

        // Create variants A and B
        $test->variants()->createMany([
            [
                'name' => 'A',
                'content' => $data['control_content'] ?? [],
            ],
            [
                'name' => 'B',
                'content' => $data['variant_content'] ?? [],
            ]
        ]);

        // Create segments if provided
        if (!empty($data['segments'])) {
            foreach ($data['segments'] as $segment) {
                $test->segments()->create([
                    'name' => $segment['name'],
                    'rules' => $segment['rules']
                ]);
            }
        }

        return $test->load('variants', 'segments');
    }

    public function assignVariant(AbTest $test, User $user): ?AbTestVariant
    {
        // Check if test is running
        if (!$test->isActive()) {
            return null;
        }

        // Check if user matches any segments
        if ($test->segments()->exists()) {
            $matches = false;
            foreach ($test->segments as $segment) {
                if ($segment->matchesUser($user)) {
                    $matches = true;
                    break;
                }
            }

            if (!$matches) {
                return null;
            }
        }

        // Use consistent hashing to ensure the same user always gets the same variant
        $hash = crc32($test->id . $user->id);
        $variant = $test->variants[$hash % 2]; // 0 = A, 1 = B

        // Record impression
        $variant->recordImpression();

        return $variant;
    }

    public function recordConversion(AbTestVariant $variant, float $value = 0, ?array $metadata = null): void
    {
        $variant->recordConversion($value);
        
        if ($metadata) {
            $variant->events()->create([
                'ab_test_id' => $variant->ab_test_id,
                'event_type' => 'conversion',
                'metadata' => $metadata,
                'value' => $value,
                'created_at' => now(),
            ]);
        }
    }

    public function getActiveTests(): Collection
    {
        return AbTest::where('status', 'running')
            ->with(['variants', 'segments'])
            ->get();
    }

    public function getTestResults(AbTest $test): array
    {
        $variants = $test->variants()->get();
        
        if ($variants->count() !== 2) {
            return [];
        }

        [$control, $variant] = $variants;

        $results = [
            'test_name' => $test->name,
            'status' => $test->status,
            'duration' => [
                'started_at' => $test->started_at,
                'ended_at' => $test->ended_at,
            ],
            'total_participants' => $control->impressions + $variant->impressions,
            'total_conversions' => $control->conversions + $variant->conversions,
            'control' => [
                'name' => $control->name,
                'impressions' => $control->impressions,
                'conversions' => $control->conversions,
                'conversion_rate' => $control->conversion_rate,
                'revenue' => $control->revenue,
                'metrics' => $control->metrics,
            ],
            'variant' => [
                'name' => $variant->name,
                'impressions' => $variant->impressions,
                'conversions' => $variant->conversions,
                'conversion_rate' => $variant->conversion_rate,
                'revenue' => $variant->revenue,
                'metrics' => $variant->metrics,
            ],
            'improvement' => [
                'conversion_rate' => $this->calculateImprovement($variant->conversion_rate, $control->conversion_rate),
                'revenue' => $this->calculateImprovement($variant->revenue, $control->revenue),
            ],
            'confidence_level' => $test->confidence_level,
            'winner' => $test->winner,
        ];

        return $results;
    }

    protected function calculateImprovement(float $newValue, float $baseValue): float
    {
        if ($baseValue == 0) {
            return 0;
        }

        return (($newValue - $baseValue) / $baseValue) * 100;
    }
}
