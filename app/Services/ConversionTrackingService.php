<?php

namespace App\Services;

use App\Models\AbTest;
use App\Models\AbTestVariant;
use App\Models\Conversion;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class ConversionTrackingService
{
    protected $abTestingService;

    public function __construct(AbTestingService $abTestingService)
    {
        $this->abTestingService = $abTestingService;
    }

    public function trackConversion(AbTestVariant $variant, array $data)
    {
        // Create conversion record
        $conversion = $variant->conversions()->create([
            'value' => $data['value'] ?? 0,
            'revenue' => $data['revenue'] ?? 0,
            'cost' => $data['cost'] ?? 0,
            'metadata' => $data['metadata'] ?? [],
            'converted_at' => now()
        ]);

        // Update real-time metrics
        $this->updateRealTimeMetrics($variant, $conversion);

        // Check if we need to recalculate test results
        if ($this->shouldRecalculateResults($variant->abTest)) {
            $this->abTestingService->calculateResults($variant->abTest);
        }

        return $conversion;
    }

    protected function updateRealTimeMetrics(AbTestVariant $variant, Conversion $conversion)
    {
        $testId = $variant->ab_test_id;
        $variantId = $variant->id;

        // Update conversion count
        Redis::hincrby("test:{$testId}:variant:{$variantId}:metrics", 'conversions', 1);
        Redis::hincrby("test:{$testId}:variant:{$variantId}:metrics", 'value', $conversion->value);
        Redis::hincrby("test:{$testId}:variant:{$variantId}:metrics", 'revenue', $conversion->revenue);
        Redis::hincrby("test:{$testId}:variant:{$variantId}:metrics", 'cost', $conversion->cost);

        // Update real-time rates
        $this->updateConversionRates($variant);
    }

    protected function updateConversionRates(AbTestVariant $variant)
    {
        $testId = $variant->ab_test_id;
        $variantId = $variant->id;
        $metrics = Redis::hgetall("test:{$testId}:variant:{$variantId}:metrics");

        if (!empty($metrics)) {
            $visits = (int) ($metrics['visits'] ?? 0);
            $conversions = (int) ($metrics['conversions'] ?? 0);
            $revenue = (float) ($metrics['revenue'] ?? 0);
            $cost = (float) ($metrics['cost'] ?? 0);

            if ($visits > 0) {
                // Calculate conversion rate
                $conversionRate = $conversions / $visits;
                Redis::hset(
                    "test:{$testId}:variant:{$variantId}:metrics",
                    'conversion_rate',
                    $conversionRate
                );

                // Calculate cost per conversion
                if ($conversions > 0) {
                    $costPerConversion = $cost / $conversions;
                    Redis::hset(
                        "test:{$testId}:variant:{$variantId}:metrics",
                        'cost_per_conversion',
                        $costPerConversion
                    );
                }

                // Calculate ROAS
                if ($cost > 0) {
                    $roas = $revenue / $cost;
                    Redis::hset(
                        "test:{$testId}:variant:{$variantId}:metrics",
                        'roas',
                        $roas
                    );
                }
            }
        }
    }

    protected function shouldRecalculateResults(AbTest $test)
    {
        $lastCalculation = Cache::get("test:{$test->id}:last_calculation");
        
        if (!$lastCalculation) {
            return true;
        }

        // Recalculate if:
        // 1. It's been more than an hour since last calculation
        // 2. We've reached the minimum sample size
        // 3. The test is about to end
        return now()->diffInHours($lastCalculation) >= 1 ||
            $test->variants->sum('conversions_count') >= $test->min_sample_size ||
            now()->diffInHours($test->end_date) <= 24;
    }

    public function trackVisit(AbTestVariant $variant)
    {
        $testId = $variant->ab_test_id;
        $variantId = $variant->id;

        // Increment visit count
        Redis::hincrby("test:{$testId}:variant:{$variantId}:metrics", 'visits', 1);

        // Update conversion rates
        $this->updateConversionRates($variant);
    }

    public function getRealTimeMetrics(AbTest $test)
    {
        $metrics = [];

        foreach ($test->variants as $variant) {
            $variantMetrics = Redis::hgetall("test:{$test->id}:variant:{$variant->id}:metrics");
            
            $metrics[$variant->id] = [
                'visits' => (int) ($variantMetrics['visits'] ?? 0),
                'conversions' => (int) ($variantMetrics['conversions'] ?? 0),
                'conversion_rate' => (float) ($variantMetrics['conversion_rate'] ?? 0),
                'cost_per_conversion' => (float) ($variantMetrics['cost_per_conversion'] ?? 0),
                'roas' => (float) ($variantMetrics['roas'] ?? 0),
                'revenue' => (float) ($variantMetrics['revenue'] ?? 0),
                'cost' => (float) ($variantMetrics['cost'] ?? 0)
            ];
        }

        return $metrics;
    }

    public function resetRealTimeMetrics(AbTest $test)
    {
        foreach ($test->variants as $variant) {
            Redis::del("test:{$test->id}:variant:{$variant->id}:metrics");
        }
    }
}
