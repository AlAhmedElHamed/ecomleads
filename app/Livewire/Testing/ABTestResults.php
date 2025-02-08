<?php

namespace App\Livewire\Testing;

use App\Models\ABTest;
use App\Models\ABTestEvent;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ABTestResults extends Component
{
    public $test;
    public $selectedMetrics = ['conversion_rate', 'engagement_rate'];
    public $timeframe = '30d';
    public $segmentBy = 'none';
    public $showAdvancedStats = false;
    public $exportFormat = 'csv';

    protected $queryString = [
        'selectedMetrics',
        'timeframe' => ['except' => '30d'],
        'segmentBy' => ['except' => 'none'],
        'showAdvancedStats' => ['except' => false]
    ];

    public function mount(ABTest $test)
    {
        $this->test = $test;
    }

    public function getMetricsProperty()
    {
        return [
            'conversion_rate' => __('Conversion Rate'),
            'engagement_rate' => __('Engagement Rate'),
            'bounce_rate' => __('Bounce Rate'),
            'avg_session_duration' => __('Avg. Session Duration'),
            'revenue_per_user' => __('Revenue per User'),
            'retention_rate' => __('Retention Rate')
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

    public function getSegmentOptionsProperty()
    {
        return [
            'none' => __('No Segmentation'),
            'device' => __('Device Type'),
            'location' => __('Location'),
            'user_type' => __('User Type'),
            'traffic_source' => __('Traffic Source')
        ];
    }

    public function getResultsDataProperty()
    {
        $endDate = Carbon::now();
        $startDate = match($this->timeframe) {
            '7d' => $endDate->copy()->subDays(7),
            '30d' => $endDate->copy()->subDays(30),
            '90d' => $endDate->copy()->subDays(90),
            'all' => Carbon::parse($this->test->start_date)
        };

        $query = ABTestEvent::query()
            ->where('test_id', $this->test->id)
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($this->segmentBy !== 'none') {
            $query->addSelect($this->segmentBy);
        }

        $baseMetrics = $query->addSelect(
            'variant_id',
            DB::raw('COUNT(DISTINCT user_id) as total_users'),
            DB::raw('COUNT(DISTINCT CASE WHEN event_type = "conversion" THEN user_id END) as conversions'),
            DB::raw('COUNT(DISTINCT CASE WHEN event_type = "engagement" THEN user_id END) as engagements'),
            DB::raw('COUNT(DISTINCT CASE WHEN event_type = "bounce" THEN session_id END) as bounces'),
            DB::raw('AVG(CASE WHEN event_type = "session" THEN duration END) as avg_duration'),
            DB::raw('SUM(CASE WHEN event_type = "revenue" THEN amount ELSE 0 END) as total_revenue')
        );

        if ($this->segmentBy !== 'none') {
            $baseMetrics->groupBy(['variant_id', $this->segmentBy]);
        } else {
            $baseMetrics->groupBy('variant_id');
        }

        $results = $baseMetrics->get();

        return $this->processResults($results);
    }

    protected function processResults($results)
    {
        $processed = [];
        $controlData = $results->first(fn($r) => $r->variant_id === $this->test->variants()->where('is_control', true)->first()->id);

        foreach ($results as $result) {
            $metrics = [
                'total_users' => $result->total_users,
                'conversion_rate' => $this->calculateRate($result->conversions, $result->total_users),
                'engagement_rate' => $this->calculateRate($result->engagements, $result->total_users),
                'bounce_rate' => $this->calculateRate($result->bounces, $result->total_users),
                'avg_session_duration' => round($result->avg_duration ?? 0, 2),
                'revenue_per_user' => $result->total_users > 0 ? round($result->total_revenue / $result->total_users, 2) : 0
            ];

            if ($this->showAdvancedStats) {
                $metrics = array_merge($metrics, $this->calculateAdvancedStats($result, $controlData));
            }

            $key = $this->segmentBy !== 'none' ? "{$result->variant_id}_{$result->{$this->segmentBy}}" : $result->variant_id;
            $processed[$key] = [
                'variant_id' => $result->variant_id,
                'segment' => $this->segmentBy !== 'none' ? $result->{$this->segmentBy} : null,
                'metrics' => $metrics
            ];
        }

        return collect($processed);
    }

    protected function calculateRate($numerator, $denominator)
    {
        return $denominator > 0 ? round(($numerator / $denominator) * 100, 2) : 0;
    }

    protected function calculateAdvancedStats($result, $control)
    {
        if (!$control || $result->variant_id === $control->variant_id) {
            return [
                'improvement' => 0,
                'confidence' => 0,
                'sample_size' => 0
            ];
        }

        $variantRate = $this->calculateRate($result->conversions, $result->total_users) / 100;
        $controlRate = $this->calculateRate($control->conversions, $control->total_users) / 100;

        $improvement = $controlRate > 0 ? (($variantRate - $controlRate) / $controlRate) * 100 : 0;

        // Calculate statistical significance using Z-test
        $pooledStdErr = sqrt(
            ($controlRate * (1 - $controlRate) / $control->total_users) +
            ($variantRate * (1 - $variantRate) / $result->total_users)
        );

        $zScore = $pooledStdErr > 0 ? ($variantRate - $controlRate) / $pooledStdErr : 0;
        $confidence = (1 - $this->normalCDF(abs($zScore))) * 2;

        // Calculate required sample size for 95% confidence and 80% power
        $effect = abs($variantRate - $controlRate);
        $avgRate = ($variantRate + $controlRate) / 2;
        $sampleSize = $effect > 0 ? $this->calculateRequiredSampleSize($avgRate, $effect) : 0;

        return [
            'improvement' => round($improvement, 2),
            'confidence' => round((1 - $confidence) * 100, 2),
            'sample_size' => $sampleSize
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

    protected function calculateRequiredSampleSize($baseRate, $minDetectableEffect, $power = 0.8, $significance = 0.05)
    {
        $z_alpha = 1.96; // 95% confidence
        $z_beta = 0.84;  // 80% power
        
        $p1 = $baseRate;
        $p2 = $baseRate * (1 + $minDetectableEffect);
        
        $pooled = ($p1 + $p2) / 2;
        
        return ceil(
            pow($z_alpha * sqrt(2 * $pooled * (1 - $pooled)) + $z_beta * sqrt($p1 * (1 - $p1) + $p2 * (1 - $p2)), 2) /
            pow($p2 - $p1, 2)
        );
    }

    public function exportResults()
    {
        $data = $this->resultsData;
        $filename = "ab_test_results_{$this->test->id}_{$this->timeframe}.{$this->exportFormat}";

        // Implementation for different export formats
        match($this->exportFormat) {
            'csv' => $this->exportToCsv($data, $filename),
            'xlsx' => $this->exportToExcel($data, $filename),
            'pdf' => $this->exportToPdf($data, $filename)
        };

        session()->flash('message', __('Results exported successfully.'));
    }

    protected function exportToCsv($data, $filename)
    {
        $headers = ['Variant', 'Segment'];
        foreach ($this->selectedMetrics as $metric) {
            $headers[] = $this->metrics[$metric];
        }
        if ($this->showAdvancedStats) {
            $headers = array_merge($headers, ['Improvement', 'Confidence', 'Required Sample Size']);
        }

        $rows = [];
        foreach ($data as $row) {
            $rowData = [
                $this->test->variants->find($row['variant_id'])->name,
                $row['segment'] ?? 'All'
            ];

            foreach ($this->selectedMetrics as $metric) {
                $rowData[] = $row['metrics'][$metric];
            }

            if ($this->showAdvancedStats) {
                $rowData = array_merge($rowData, [
                    $row['metrics']['improvement'] ?? 0,
                    $row['metrics']['confidence'] ?? 0,
                    $row['metrics']['sample_size'] ?? 0
                ]);
            }

            $rows[] = $rowData;
        }

        $csv = Writer::createFromString('');
        $csv->insertOne($headers);
        $csv->insertAll($rows);

        Storage::disk('public')->put("exports/{$filename}", $csv->toString());
        return Storage::disk('public')->download("exports/{$filename}");
    }

    public function render()
    {
        return view('livewire.testing.ab-test-results', [
            'results' => $this->resultsData
        ]);
    }
}
