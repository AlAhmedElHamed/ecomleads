<?php

namespace App\Livewire\Testing;

use App\Models\ABTest;
use App\Models\ABTestEvent;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticalAnalysis extends Component
{
    public $test;
    public $timeframe = '30d';
    public $metric = 'conversion_rate';
    public $confidenceLevel = 0.95;
    public $showAdvancedMetrics = false;

    protected $queryString = [
        'timeframe' => ['except' => '30d'],
        'metric' => ['except' => 'conversion_rate'],
        'confidenceLevel' => ['except' => 0.95],
        'showAdvancedMetrics' => ['except' => false]
    ];

    public function mount(ABTest $test)
    {
        $this->test = $test;
    }

    public function getMetricsProperty()
    {
        return [
            'conversion_rate' => __('Conversion Rate'),
            'revenue_per_user' => __('Revenue per User'),
            'engagement_rate' => __('Engagement Rate'),
            'bounce_rate' => __('Bounce Rate'),
            'avg_session_duration' => __('Average Session Duration')
        ];
    }

    public function getTimeframesProperty()
    {
        return [
            '7d' => __('Last 7 Days'),
            '30d' => __('Last 30 Days'),
            '90d' => __('Last 90 Days'),
            'all' => __('All Time')
        ];
    }

    public function getConfidenceLevelsProperty()
    {
        return [
            0.90 => '90%',
            0.95 => '95%',
            0.99 => '99%'
        ];
    }

    public function getAnalysisResultsProperty()
    {
        $endDate = Carbon::now();
        $startDate = match($this->timeframe) {
            '7d' => $endDate->copy()->subDays(7),
            '30d' => $endDate->copy()->subDays(30),
            '90d' => $endDate->copy()->subDays(90),
            'all' => $this->test->start_date
        };

        $controlVariant = $this->test->variants()->where('is_control', true)->first();
        if (!$controlVariant) {
            return null;
        }

        $results = [];
        foreach ($this->test->variants as $variant) {
            $variantData = $this->calculateVariantMetrics($variant, $startDate, $endDate);
            
            if ($variant->id !== $controlVariant->id) {
                $variantData = array_merge(
                    $variantData,
                    $this->calculateStatisticalSignificance(
                        $variantData,
                        $this->calculateVariantMetrics($controlVariant, $startDate, $endDate)
                    )
                );
            }

            $results[$variant->id] = array_merge(
                ['name' => $variant->name, 'is_control' => $variant->is_control],
                $variantData
            );
        }

        return collect($results);
    }

    protected function calculateVariantMetrics($variant, $startDate, $endDate)
    {
        $data = ABTestEvent::where('test_id', $this->test->id)
            ->where('variant_id', $variant->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COUNT(DISTINCT user_id) as total_users'),
                DB::raw('COUNT(DISTINCT CASE WHEN event_type = "conversion" THEN user_id END) as conversions'),
                DB::raw('SUM(CASE WHEN event_type = "revenue" THEN amount ELSE 0 END) as total_revenue'),
                DB::raw('COUNT(DISTINCT CASE WHEN event_type = "engagement" THEN user_id END) as engagements'),
                DB::raw('COUNT(DISTINCT CASE WHEN event_type = "bounce" THEN session_id END) as bounces'),
                DB::raw('AVG(CASE WHEN event_type = "session" THEN duration END) as avg_duration')
            )
            ->first();

        $metrics = [
            'sample_size' => $data->total_users,
            'conversion_rate' => $this->calculateRate($data->conversions, $data->total_users),
            'revenue_per_user' => $data->total_users > 0 ? $data->total_revenue / $data->total_users : 0,
            'engagement_rate' => $this->calculateRate($data->engagements, $data->total_users),
            'bounce_rate' => $this->calculateRate($data->bounces, $data->total_users),
            'avg_session_duration' => $data->avg_duration ?? 0
        ];

        if ($this->showAdvancedMetrics) {
            $metrics = array_merge($metrics, [
                'standard_error' => $this->calculateStandardError($metrics[$this->metric], $data->total_users),
                'confidence_interval' => $this->calculateConfidenceInterval(
                    $metrics[$this->metric],
                    $data->total_users,
                    $this->confidenceLevel
                )
            ]);
        }

        return $metrics;
    }

    protected function calculateRate($numerator, $denominator)
    {
        return $denominator > 0 ? ($numerator / $denominator) : 0;
    }

    protected function calculateStandardError($proportion, $sampleSize)
    {
        return $sampleSize > 0 ? sqrt(($proportion * (1 - $proportion)) / $sampleSize) : 0;
    }

    protected function calculateConfidenceInterval($proportion, $sampleSize, $confidenceLevel)
    {
        $zScore = match($confidenceLevel) {
            0.90 => 1.645,
            0.95 => 1.96,
            0.99 => 2.576,
            default => 1.96
        };

        $standardError = $this->calculateStandardError($proportion, $sampleSize);
        $margin = $zScore * $standardError;

        return [
            'lower' => max(0, $proportion - $margin),
            'upper' => min(1, $proportion + $margin)
        ];
    }

    protected function calculateStatisticalSignificance($variant, $control)
    {
        $metricValue = $variant[$this->metric];
        $controlValue = $control[$this->metric];
        
        // Calculate relative improvement
        $improvement = $controlValue != 0 ? (($metricValue - $controlValue) / $controlValue) : 0;

        // Calculate Z-score
        $pooledStandardError = sqrt(
            pow($this->calculateStandardError($metricValue, $variant['sample_size']), 2) +
            pow($this->calculateStandardError($controlValue, $control['sample_size']), 2)
        );

        $zScore = $pooledStandardError > 0 ? ($metricValue - $controlValue) / $pooledStandardError : 0;
        
        // Calculate p-value using normal distribution
        $pValue = 2 * (1 - $this->normalCDF(abs($zScore)));

        // Calculate minimum detectable effect
        $mde = $this->calculateMinimumDetectableEffect(
            $control['sample_size'],
            $variant['sample_size'],
            $controlValue,
            $this->confidenceLevel,
            0.8 // Power
        );

        return [
            'improvement' => $improvement,
            'z_score' => $zScore,
            'p_value' => $pValue,
            'significant' => $pValue < (1 - $this->confidenceLevel),
            'minimum_detectable_effect' => $mde
        ];
    }

    protected function normalCDF($x)
    {
        $b1 = 0.319381530;
        $b2 = -0.356563782;
        $b3 = 1.781477937;
        $b4 = -1.821255978;
        $b5 = 1.330274429;
        $p = 0.2316419;
        $c = 0.39894228;

        if ($x >= 0.0) {
            $t = 1.0 / (1.0 + $p * $x);
            return (1.0 - $c * exp(-$x * $x / 2.0) * $t *
                ($t * ($t * ($t * ($t * $b5 + $b4) + $b3) + $b2) + $b1));
        }
        
        $t = 1.0 / (1.0 - $p * $x);
        return ($c * exp(-$x * $x / 2.0) * $t *
            ($t * ($t * ($t * ($t * $b5 + $b4) + $b3) + $b2) + $b1));
    }

    protected function calculateMinimumDetectableEffect($n1, $n2, $baseRate, $alpha, $power)
    {
        $zAlpha = match($alpha) {
            0.90 => 1.645,
            0.95 => 1.96,
            0.99 => 2.576,
            default => 1.96
        };
        $zBeta = 0.84; // For 80% power

        $p = $baseRate;
        $se = sqrt(($p * (1 - $p)) * (1/$n1 + 1/$n2));
        
        return ($zAlpha + $zBeta) * $se / $p;
    }

    public function exportAnalysis()
    {
        $results = $this->analysisResults;
        $filename = "ab_test_analysis_{$this->test->id}_{$this->timeframe}.csv";

        $headers = [
            'Variant',
            'Sample Size',
            $this->metrics[$this->metric]
        ];

        if ($this->showAdvancedMetrics) {
            $headers = array_merge($headers, [
                'Standard Error',
                'CI Lower',
                'CI Upper',
                'Improvement',
                'Z-Score',
                'P-Value',
                'Significant',
                'Min. Detectable Effect'
            ]);
        }

        $rows = [];
        foreach ($results as $result) {
            $row = [
                $result['name'],
                $result['sample_size'],
                $result[$this->metric]
            ];

            if ($this->showAdvancedMetrics) {
                $row = array_merge($row, [
                    $result['standard_error'] ?? '',
                    $result['confidence_interval']['lower'] ?? '',
                    $result['confidence_interval']['upper'] ?? '',
                    $result['improvement'] ?? '',
                    $result['z_score'] ?? '',
                    $result['p_value'] ?? '',
                    $result['significant'] ?? '',
                    $result['minimum_detectable_effect'] ?? ''
                ]);
            }

            $rows[] = $row;
        }

        $csv = Writer::createFromString('');
        $csv->insertOne($headers);
        $csv->insertAll($rows);

        Storage::disk('public')->put("exports/{$filename}", $csv->toString());
        return Storage::disk('public')->download("exports/{$filename}");
    }

    public function render()
    {
        return view('livewire.testing.statistical-analysis', [
            'results' => $this->analysisResults
        ]);
    }
}
