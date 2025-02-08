<?php

namespace App\Livewire\AbTests;

use App\Models\AbTest;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class AbTestInsights extends Component
{
    use WithPagination;

    public $selectedTimeframe = '7d';
    public $selectedMetric = 'conversion_rate';
    public $selectedType = '';

    protected $queryString = [
        'selectedTimeframe' => ['except' => '7d'],
        'selectedMetric' => ['except' => 'conversion_rate'],
        'selectedType' => ['except' => ''],
    ];

    public function getMetrics()
    {
        $query = AbTest::query()
            ->where('status', 'running')
            ->when($this->selectedType, fn($q) => $q->where('type', $this->selectedType))
            ->when($this->selectedTimeframe, function($q) {
                return match($this->selectedTimeframe) {
                    '24h' => $q->where('updated_at', '>=', now()->subDay()),
                    '7d' => $q->where('updated_at', '>=', now()->subDays(7)),
                    '30d' => $q->where('updated_at', '>=', now()->subDays(30)),
                    '90d' => $q->where('updated_at', '>=', now()->subDays(90)),
                    default => $q
                };
            });

        $metrics = [
            'total_tests' => $query->count(),
            'total_impressions' => $query->withSum('variants', 'impressions')->get()->sum('variants_sum_impressions'),
            'total_conversions' => $query->withSum('variants', 'conversions')->get()->sum('variants_sum_conversions'),
            'average_improvement' => $this->calculateAverageImprovement($query->get()),
            'significant_winners' => $query->whereNotNull('winner')->count(),
            'top_performing_type' => $this->getTopPerformingType(),
        ];

        return $metrics;
    }

    protected function calculateAverageImprovement($tests)
    {
        $improvements = $tests->map(function($test) {
            $control = $test->variants->firstWhere('name', $test->control_variant);
            $variant = $test->variants->firstWhere('name', $test->test_variant);
            
            if (!$control || !$variant || $control->conversion_rate == 0) {
                return 0;
            }

            return (($variant->conversion_rate - $control->conversion_rate) / $control->conversion_rate) * 100;
        });

        return $improvements->avg() ?? 0;
    }

    protected function getTopPerformingType()
    {
        return AbTest::query()
            ->select('type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('winner')
            ->groupBy('type')
            ->orderByDesc('count')
            ->first()?->type ?? 'N/A';
    }

    public function getActiveTests()
    {
        return AbTest::query()
            ->where('status', 'running')
            ->when($this->selectedType, fn($q) => $q->where('type', $this->selectedType))
            ->when($this->selectedTimeframe, function($q) {
                return match($this->selectedTimeframe) {
                    '24h' => $q->where('updated_at', '>=', now()->subDay()),
                    '7d' => $q->where('updated_at', '>=', now()->subDays(7)),
                    '30d' => $q->where('updated_at', '>=', now()->subDays(30)),
                    '90d' => $q->where('updated_at', '>=', now()->subDays(90)),
                    default => $q
                };
            })
            ->with(['variants'])
            ->latest()
            ->paginate(5);
    }

    public function render()
    {
        return view('livewire.ab-tests.insights', [
            'metrics' => $this->getMetrics(),
            'activeTests' => $this->getActiveTests(),
        ]);
    }
}
