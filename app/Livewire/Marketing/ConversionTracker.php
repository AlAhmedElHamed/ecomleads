<?php

namespace App\Livewire\Marketing;

use App\Models\Team;
use App\Models\Campaign;
use App\Models\AbTestConversion;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ConversionTracker extends Component
{
    use WithPagination;

    public Team $team;
    public $dateRange = '';
    public $selectedCampaign = '';
    public $conversionType = '';
    public $groupBy = 'day';

    protected $queryString = [
        'dateRange' => ['except' => ''],
        'selectedCampaign' => ['except' => ''],
        'conversionType' => ['except' => ''],
        'groupBy' => ['except' => 'day']
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->dateRange = now()->subDays(30)->format('Y-m-d') . ' - ' . now()->format('Y-m-d');
    }

    public function getMetricsProperty()
    {
        $query = AbTestConversion::query()
            ->join('ab_test_variants', 'ab_test_conversions.variant_id', '=', 'ab_test_variants.id')
            ->join('ab_tests', 'ab_test_variants.ab_test_id', '=', 'ab_tests.id')
            ->join('campaigns', 'ab_tests.campaign_id', '=', 'campaigns.id')
            ->where('campaigns.team_id', $this->team->id);

        if ($this->selectedCampaign) {
            $query->where('campaigns.id', $this->selectedCampaign);
        }

        if ($this->conversionType) {
            $query->where('conversion_type', $this->conversionType);
        }

        if ($this->dateRange) {
            [$start, $end] = explode(' - ', $this->dateRange);
            $query->whereBetween('ab_test_conversions.created_at', [
                Carbon::parse($start)->startOfDay(),
                Carbon::parse($end)->endOfDay()
            ]);
        }

        return [
            'total_conversions' => $query->count(),
            'total_revenue' => $query->sum('revenue'),
            'average_value' => $query->avg('value'),
            'conversion_rate' => $this->calculateConversionRate()
        ];
    }

    public function getConversionTrendsProperty()
    {
        $format = match($this->groupBy) {
            'hour' => '%Y-%m-%d %H:00',
            'day' => '%Y-%m-%d',
            'week' => '%Y-%u',
            'month' => '%Y-%m'
        };

        return AbTestConversion::query()
            ->join('ab_test_variants', 'ab_test_conversions.variant_id', '=', 'ab_test_variants.id')
            ->join('ab_tests', 'ab_test_variants.ab_test_id', '=', 'ab_tests.id')
            ->join('campaigns', 'ab_tests.campaign_id', '=', 'campaigns.id')
            ->where('campaigns.team_id', $this->team->id)
            ->when($this->selectedCampaign, fn($q) => $q->where('campaigns.id', $this->selectedCampaign))
            ->when($this->conversionType, fn($q) => $q->where('conversion_type', $this->conversionType))
            ->when($this->dateRange, function($q) {
                [$start, $end] = explode(' - ', $this->dateRange);
                return $q->whereBetween('ab_test_conversions.created_at', [
                    Carbon::parse($start)->startOfDay(),
                    Carbon::parse($end)->endOfDay()
                ]);
            })
            ->select(
                DB::raw("DATE_FORMAT(ab_test_conversions.created_at, '$format') as period"),
                DB::raw('COUNT(*) as conversions'),
                DB::raw('SUM(revenue) as revenue'),
                DB::raw('AVG(value) as value')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();
    }

    public function getConversionTypesProperty()
    {
        return AbTestConversion::query()
            ->join('ab_test_variants', 'ab_test_conversions.variant_id', '=', 'ab_test_variants.id')
            ->join('ab_tests', 'ab_test_variants.ab_test_id', '=', 'ab_tests.id')
            ->join('campaigns', 'ab_tests.campaign_id', '=', 'campaigns.id')
            ->where('campaigns.team_id', $this->team->id)
            ->distinct()
            ->pluck('conversion_type');
    }

    public function getCampaignsProperty()
    {
        return Campaign::where('team_id', $this->team->id)
            ->where('status', 'active')
            ->get();
    }

    protected function calculateConversionRate()
    {
        $query = DB::table('ab_test_variants')
            ->join('ab_tests', 'ab_test_variants.ab_test_id', '=', 'ab_tests.id')
            ->join('campaigns', 'ab_tests.campaign_id', '=', 'campaigns.id')
            ->where('campaigns.team_id', $this->team->id);

        if ($this->selectedCampaign) {
            $query->where('campaigns.id', $this->selectedCampaign);
        }

        $totalVisitors = $query->sum('visitors');
        $totalConversions = $this->metrics['total_conversions'];

        return $totalVisitors > 0 ? ($totalConversions / $totalVisitors) * 100 : 0;
    }

    public function render()
    {
        return view('livewire.marketing.conversion-tracker');
    }
}
