<?php

namespace App\Livewire\Marketing;

use Livewire\Component;
use App\Models\Campaign;
use App\Models\Lead;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CampaignMetrics extends Component
{
    public $timeRange = '7d';
    public $selectedCampaigns = [];
    public $metrics = [];
    public $showFilters = false;
    public $campaignTypes = [];
    public $selectedType = '';
    public $dateRange = [];
    public $customStartDate;
    public $customEndDate;
    
    protected $queryString = [
        'timeRange' => ['except' => '7d'],
        'selectedType' => ['except' => ''],
        'selectedCampaigns' => ['except' => []],
    ];

    public function mount()
    {
        $this->campaignTypes = Campaign::distinct('type')->pluck('type');
        $this->initializeDateRange();
        $this->loadMetrics();
    }

    public function initializeDateRange()
    {
        switch ($this->timeRange) {
            case '24h':
                $this->dateRange = [now()->subDay(), now()];
                break;
            case '7d':
                $this->dateRange = [now()->subDays(7), now()];
                break;
            case '30d':
                $this->dateRange = [now()->subDays(30), now()];
                break;
            case 'custom':
                if ($this->customStartDate && $this->customEndDate) {
                    $this->dateRange = [
                        Carbon::parse($this->customStartDate),
                        Carbon::parse($this->customEndDate)->endOfDay()
                    ];
                }
                break;
            default:
                $this->dateRange = [now()->subDays(7), now()];
        }
    }

    public function updatedTimeRange()
    {
        $this->initializeDateRange();
        $this->loadMetrics();
    }

    public function updatedSelectedType()
    {
        $this->loadMetrics();
    }

    public function updatedSelectedCampaigns()
    {
        $this->loadMetrics();
    }

    public function loadMetrics()
    {
        $query = Campaign::query()
            ->when($this->selectedType, function ($q) {
                $q->where('type', $this->selectedType);
            })
            ->when(!empty($this->selectedCampaigns), function ($q) {
                $q->whereIn('id', $this->selectedCampaigns);
            });

        $campaigns = $query->get();

        $this->metrics = [
            'overview' => $this->getOverviewMetrics($campaigns),
            'campaigns' => $this->getCampaignMetrics($campaigns),
            'trends' => $this->getTrendMetrics($campaigns),
            'sources' => $this->getSourceMetrics($campaigns),
            'conversions' => $this->getConversionMetrics($campaigns),
        ];
    }

    protected function getOverviewMetrics($campaigns)
    {
        $campaignIds = $campaigns->pluck('id');

        return [
            'total_leads' => Lead::whereIn('campaign_id', $campaignIds)
                ->whereBetween('created_at', $this->dateRange)
                ->count(),
            'total_spend' => $campaigns->sum('spend'),
            'total_revenue' => Lead::whereIn('campaign_id', $campaignIds)
                ->whereBetween('created_at', $this->dateRange)
                ->sum('value'),
            'conversion_rate' => Lead::whereIn('campaign_id', $campaignIds)
                ->whereBetween('created_at', $this->dateRange)
                ->where('converted', true)
                ->count() / max(1, Lead::whereIn('campaign_id', $campaignIds)
                    ->whereBetween('created_at', $this->dateRange)
                    ->count()) * 100,
        ];
    }

    protected function getCampaignMetrics($campaigns)
    {
        return $campaigns->map(function ($campaign) {
            $leads = $campaign->leads()
                ->whereBetween('created_at', $this->dateRange)
                ->get();

            $totalLeads = $leads->count();
            $convertedLeads = $leads->where('converted', true)->count();
            
            return [
                'id' => $campaign->id,
                'name' => $campaign->name,
                'type' => $campaign->type,
                'leads' => $totalLeads,
                'spend' => $campaign->spend,
                'revenue' => $leads->sum('value'),
                'conversion_rate' => $totalLeads > 0 ? ($convertedLeads / $totalLeads * 100) : 0,
                'cost_per_lead' => $totalLeads > 0 ? ($campaign->spend / $totalLeads) : 0,
                'roi' => $campaign->spend > 0 ? (($leads->sum('value') - $campaign->spend) / $campaign->spend * 100) : 0,
            ];
        });
    }

    protected function getTrendMetrics($campaigns)
    {
        $campaignIds = $campaigns->pluck('id');
        $startDate = $this->dateRange[0];
        $endDate = $this->dateRange[1];
        $interval = $this->getTimeInterval();

        return Lead::whereIn('campaign_id', $campaignIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw("DATE_FORMAT(created_at, '{$interval}') as date"),
                DB::raw('COUNT(*) as leads'),
                DB::raw('SUM(CASE WHEN converted = 1 THEN 1 ELSE 0 END) as conversions'),
                DB::raw('SUM(value) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    protected function getSourceMetrics($campaigns)
    {
        $campaignIds = $campaigns->pluck('id');

        return Lead::whereIn('campaign_id', $campaignIds)
            ->whereBetween('created_at', $this->dateRange)
            ->select('source', 
                DB::raw('COUNT(*) as leads'),
                DB::raw('SUM(CASE WHEN converted = 1 THEN 1 ELSE 0 END) as conversions'),
                DB::raw('SUM(value) as revenue')
            )
            ->groupBy('source')
            ->orderByDesc('leads')
            ->get();
    }

    protected function getConversionMetrics($campaigns)
    {
        $campaignIds = $campaigns->pluck('id');

        return Lead::whereIn('campaign_id', $campaignIds)
            ->whereBetween('created_at', $this->dateRange)
            ->select(
                'conversion_stage',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(value) as value')
            )
            ->groupBy('conversion_stage')
            ->orderBy('conversion_stage')
            ->get();
    }

    protected function getTimeInterval()
    {
        $days = $this->dateRange[0]->diffInDays($this->dateRange[1]);
        
        if ($days <= 2) {
            return '%Y-%m-%d %H:00:00'; // Hourly
        } elseif ($days <= 31) {
            return '%Y-%m-%d'; // Daily
        } else {
            return '%Y-%m'; // Monthly
        }
    }

    public function render()
    {
        return view('livewire.marketing.campaign-metrics', [
            'campaigns' => Campaign::when($this->selectedType, function ($query) {
                $query->where('type', $this->selectedType);
            })->get(),
        ]);
    }
}
