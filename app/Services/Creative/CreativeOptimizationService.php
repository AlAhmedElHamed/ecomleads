<?php

namespace App\Services\Creative;

use App\Models\CreativeOptimization;
use App\Models\CreativeVariant;
use App\Models\OptimizationResult;
use App\Models\VariantMetric;
use Illuminate\Support\Facades\DB;

class CreativeOptimizationService
{
    public function create(array $data): CreativeOptimization
    {
        return DB::transaction(function () use ($data) {
            return CreativeOptimization::create([
                ...$data,
                'status' => $data['status'] ?? 'draft',
            ]);
        });
    }

    public function update(CreativeOptimization $optimization, array $data): CreativeOptimization
    {
        return DB::transaction(function () use ($optimization, $data) {
            $optimization->update($data);
            return $optimization;
        });
    }

    public function delete(CreativeOptimization $optimization): bool
    {
        return DB::transaction(function () use ($optimization) {
            $optimization->variants()->delete();
            $optimization->results()->delete();
            return $optimization->delete();
        });
    }

    public function addVariant(CreativeOptimization $optimization, array $data): CreativeVariant
    {
        return DB::transaction(function () use ($optimization, $data) {
            return $optimization->variants()->create([
                ...$data,
                'status' => $data['status'] ?? 'draft',
            ]);
        });
    }

    public function updateVariant(CreativeVariant $variant, array $data): CreativeVariant
    {
        return DB::transaction(function () use ($variant, $data) {
            $variant->update($data);
            return $variant;
        });
    }

    public function deleteVariant(CreativeVariant $variant): bool
    {
        return DB::transaction(function () use ($variant) {
            $variant->metrics()->delete();
            return $variant->delete();
        });
    }

    public function recordMetric(CreativeVariant $variant, array $data): VariantMetric
    {
        return DB::transaction(function () use ($variant, $data) {
            return $variant->metrics()->create($data);
        });
    }

    public function completeOptimization(CreativeOptimization $optimization, array $data): OptimizationResult
    {
        return DB::transaction(function () use ($optimization, $data) {
            // Update optimization status
            $optimization->update(['status' => 'completed']);

            // Create optimization result
            return OptimizationResult::create([
                'creative_optimization_id' => $optimization->id,
                'winning_variant_id' => $data['winning_variant_id'],
                'metrics' => $data['metrics'],
                'insights' => $data['insights'],
                'recommendations' => $data['recommendations'],
                'metadata' => $data['metadata'] ?? [],
                'team_id' => $optimization->team_id,
                'created_by' => $data['created_by'],
            ]);
        });
    }

    public function generateInsights(CreativeOptimization $optimization): array
    {
        $variants = $optimization->variants()->with('metrics')->get();
        $metrics = [];
        $insights = [];
        $recommendations = [];

        // Calculate metrics for each variant
        foreach ($variants as $variant) {
            $variantMetrics = $this->calculateVariantMetrics($variant);
            $metrics[$variant->id] = $variantMetrics;
        }

        // Find winning variant
        $winningVariant = $this->determineWinningVariant($variants, $metrics);

        // Generate insights and recommendations
        $insights = $this->analyzeResults($variants, $metrics, $winningVariant);
        $recommendations = $this->generateRecommendations($insights);

        return [
            'winning_variant_id' => $winningVariant->id,
            'metrics' => $metrics,
            'insights' => $insights,
            'recommendations' => $recommendations,
        ];
    }

    protected function calculateVariantMetrics(CreativeVariant $variant): array
    {
        $metrics = $variant->metrics()
            ->where('start_date', '>=', now()->subDays(30))
            ->get()
            ->groupBy('metric_type');

        return [
            'impressions' => $metrics->get('impressions', collect())->sum('value'),
            'clicks' => $metrics->get('clicks', collect())->sum('value'),
            'conversions' => $metrics->get('conversions', collect())->sum('value'),
            'spend' => $metrics->get('spend', collect())->sum('value'),
            'ctr' => $this->calculateCTR($metrics),
            'cpc' => $this->calculateCPC($metrics),
            'conversion_rate' => $this->calculateConversionRate($metrics),
        ];
    }

    protected function determineWinningVariant($variants, $metrics): CreativeVariant
    {
        // Simple example: choose variant with highest CTR
        $bestCTR = 0;
        $winningVariant = null;

        foreach ($variants as $variant) {
            $variantMetrics = $metrics[$variant->id];
            if ($variantMetrics['ctr'] > $bestCTR) {
                $bestCTR = $variantMetrics['ctr'];
                $winningVariant = $variant;
            }
        }

        return $winningVariant;
    }

    protected function analyzeResults($variants, $metrics, $winningVariant): array
    {
        $insights = [];

        foreach ($variants as $variant) {
            $variantMetrics = $metrics[$variant->id];
            $insights[] = [
                'variant_id' => $variant->id,
                'performance' => [
                    'ctr' => $variantMetrics['ctr'],
                    'cpc' => $variantMetrics['cpc'],
                    'conversion_rate' => $variantMetrics['conversion_rate'],
                ],
                'is_winner' => $variant->id === $winningVariant->id,
                'improvement' => $this->calculateImprovement($variantMetrics, $metrics),
            ];
        }

        return $insights;
    }

    protected function generateRecommendations(array $insights): array
    {
        $recommendations = [];

        foreach ($insights as $insight) {
            if ($insight['is_winner']) {
                $recommendations[] = [
                    'type' => 'success',
                    'message' => 'Continue using this creative variant as the control',
                    'variant_id' => $insight['variant_id'],
                ];
            } elseif ($insight['improvement'] > 0) {
                $recommendations[] = [
                    'type' => 'improvement',
                    'message' => 'Consider elements from this variant for future tests',
                    'variant_id' => $insight['variant_id'],
                ];
            } else {
                $recommendations[] = [
                    'type' => 'action',
                    'message' => 'Discontinue this variant and analyze failing elements',
                    'variant_id' => $insight['variant_id'],
                ];
            }
        }

        return $recommendations;
    }

    protected function calculateCTR($metrics): float
    {
        $impressions = $metrics->get('impressions', collect())->sum('value');
        $clicks = $metrics->get('clicks', collect())->sum('value');

        return $impressions > 0 ? ($clicks / $impressions) * 100 : 0;
    }

    protected function calculateCPC($metrics): float
    {
        $spend = $metrics->get('spend', collect())->sum('value');
        $clicks = $metrics->get('clicks', collect())->sum('value');

        return $clicks > 0 ? $spend / $clicks : 0;
    }

    protected function calculateConversionRate($metrics): float
    {
        $clicks = $metrics->get('clicks', collect())->sum('value');
        $conversions = $metrics->get('conversions', collect())->sum('value');

        return $clicks > 0 ? ($conversions / $clicks) * 100 : 0;
    }

    protected function calculateImprovement($variantMetrics, $allMetrics): float
    {
        $avgCTR = collect($allMetrics)->avg('ctr');
        return $avgCTR > 0 ? (($variantMetrics['ctr'] - $avgCTR) / $avgCTR) * 100 : 0;
    }
}
