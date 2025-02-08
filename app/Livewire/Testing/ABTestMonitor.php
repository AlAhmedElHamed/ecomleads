<?php

namespace App\Livewire\Testing;

use App\Models\ABTest;
use App\Models\ABTestVariant;
use App\Models\ABTestEvent;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ABTestMonitor extends Component
{
    use WithPagination;

    public $test;
    public $selectedDateRange = '7d';
    public $customStartDate;
    public $customEndDate;
    public $selectedMetric = 'conversion_rate';
    public $confidenceLevel = 95;
    public $showRawData = false;

    protected $queryString = [
        'selectedDateRange' => ['except' => '7d'],
        'selectedMetric' => ['except' => 'conversion_rate'],
        'confidenceLevel' => ['except' => 95],
        'showRawData' => ['except' => false]
    ];

    public function mount(ABTest $test)
    {
        $this->test = $test;
        $this->initializeDateRange();
    }

    protected function initializeDateRange()
    {
        $this->customEndDate = now()->format('Y-m-d');
        $this->customStartDate = match($this->selectedDateRange) {
            '24h' => now()->subDay()->format('Y-m-d'),
            '7d' => now()->subDays(7)->format('Y-m-d'),
            '30d' => now()->subDays(30)->format('Y-m-d'),
            'all' => $this->test->start_date,
            default => now()->subDays(7)->format('Y-m-d')
        };
    }

    public function updatedSelectedDateRange()
    {
        $this->initializeDateRange();
    }

    public function getMetricsProperty()
    {
        return [
            'conversion_rate' => __('Conversion Rate'),
            'total_conversions' => __('Total Conversions'),
            'engagement_rate' => __('Engagement Rate'),
            'bounce_rate' => __('Bounce Rate'),
            'avg_session_duration' => __('Avg. Session Duration')
        ];
    }

    public function getDateRangesProperty()
    {
        return [
            '24h' => __('Last 24 Hours'),
            '7d' => __('Last 7 Days'),
            '30d' => __('Last 30 Days'),
            'all' => __('All Time'),
            'custom' => __('Custom Range')
        ];
    }

    public function getTestDataProperty()
    {
        $query = ABTestEvent::query()
            ->where('test_id', $this->test->id)
            ->whereBetween('created_at', [
                $this->customStartDate . ' 00:00:00',
                $this->customEndDate . ' 23:59:59'
            ]);

        $metrics = $query->select(
            'variant_id',
            DB::raw('COUNT(DISTINCT user_id) as participants'),
            DB::raw('COUNT(DISTINCT CASE WHEN event_type = "conversion" THEN user_id END) as conversions'),
            DB::raw('COUNT(DISTINCT CASE WHEN event_type = "engagement" THEN user_id END) as engagements'),
            DB::raw('AVG(CASE WHEN event_type = "session" THEN duration END) as avg_duration'),
            DB::raw('COUNT(DISTINCT CASE WHEN event_type = "bounce" THEN user_id END) as bounces')
        )
        ->groupBy('variant_id')
        ->get();

        return $this->test->variants->map(function ($variant) use ($metrics) {
            $variantMetrics = $metrics->firstWhere('variant_id', $variant->id);
            $participants = $variantMetrics->participants ?? 0;
            $conversions = $variantMetrics->conversions ?? 0;
            $engagements = $variantMetrics->engagements ?? 0;
            $bounces = $variantMetrics->bounces ?? 0;

            return [
                'id' => $variant->id,
                'name' => $variant->name,
                'is_control' => $variant->is_control,
                'traffic_percentage' => $variant->traffic_percentage,
                'metrics' => [
                    'participants' => $participants,
                    'conversions' => $conversions,
                    'conversion_rate' => $participants > 0 ? ($conversions / $participants) * 100 : 0,
                    'engagement_rate' => $participants > 0 ? ($engagements / $participants) * 100 : 0,
                    'bounce_rate' => $participants > 0 ? ($bounces / $participants) * 100 : 0,
                    'avg_session_duration' => $variantMetrics->avg_duration ?? 0
                ]
            ];
        });
    }

    public function getSignificanceDataProperty()
    {
        $controlVariant = $this->testData->firstWhere('is_control', true);
        $testVariants = $this->testData->where('is_control', false);
        
        if (!$controlVariant) {
            return collect();
        }

        $controlMetrics = $controlVariant['metrics'];
        $zScore = $this->getZScore($this->confidenceLevel);

        return $testVariants->map(function ($variant) use ($controlMetrics, $zScore) {
            $variantMetrics = $variant['metrics'];
            
            // Calculate statistical significance
            $controlRate = $controlMetrics['conversion_rate'] / 100;
            $variantRate = $variantMetrics['conversion_rate'] / 100;
            
            $controlParticipants = $controlMetrics['participants'];
            $variantParticipants = $variantMetrics['participants'];
            
            $pooledStandardError = sqrt(
                ($controlRate * (1 - $controlRate) / $controlParticipants) +
                ($variantRate * (1 - $variantRate) / $variantParticipants)
            );
            
            $zStatistic = ($variantRate - $controlRate) / ($pooledStandardError ?: 1);
            
            $improvement = (($variantRate - $controlRate) / $controlRate) * 100;
            
            return [
                'variant_id' => $variant['id'],
                'variant_name' => $variant['name'],
                'improvement' => round($improvement, 2),
                'is_significant' => abs($zStatistic) > $zScore,
                'confidence' => min(99.99, (1 - (2 * (1 - $this->normalCDF(abs($zStatistic))))) * 100)
            ];
        });
    }

    protected function getZScore($confidenceLevel)
    {
        return match($confidenceLevel) {
            90 => 1.645,
            95 => 1.96,
            99 => 2.576,
            default => 1.96
        };
    }

    protected function normalCDF($x)
    {
        $t = 1 / (1 + 0.2316419 * abs($x));
        $d = 0.3989423 * exp(-($x * $x) / 2);
        $probability = $d * $t * (0.3193815 + $t * (-0.3565638 + $t * (1.781478 + $t * (-1.821256 + $t * 1.330274))));
        
        if ($x > 0) {
            $probability = 1 - $probability;
        }
        
        return $probability;
    }

    public function getChartDataProperty()
    {
        $query = ABTestEvent::query()
            ->where('test_id', $this->test->id)
            ->whereBetween('created_at', [
                $this->customStartDate . ' 00:00:00',
                $this->customEndDate . ' 23:59:59'
            ]);

        $groupBy = match($this->selectedDateRange) {
            '24h' => 'HOUR(created_at)',
            '7d', '30d' => 'DATE(created_at)',
            default => 'DATE(created_at)'
        };

        $data = $query->select(
            DB::raw("{$groupBy} as period"),
            'variant_id',
            DB::raw('COUNT(DISTINCT user_id) as participants'),
            DB::raw('COUNT(DISTINCT CASE WHEN event_type = "conversion" THEN user_id END) as conversions')
        )
        ->groupBy('period', 'variant_id')
        ->orderBy('period')
        ->get();

        return [
            'labels' => $data->pluck('period')->unique()->values(),
            'datasets' => $this->test->variants->map(function ($variant) use ($data) {
                $variantData = $data->where('variant_id', $variant->id);
                
                return [
                    'label' => $variant->name,
                    'data' => $variantData->map(function ($point) {
                        $rate = $point->participants > 0 
                            ? ($point->conversions / $point->participants) * 100 
                            : 0;
                        return round($rate, 2);
                    })
                ];
            })
        ];
    }

    public function render()
    {
        return view('livewire.testing.ab-test-monitor', [
            'testData' => $this->testData,
            'significanceData' => $this->significanceData,
            'chartData' => $this->chartData
        ]);
    }
}
