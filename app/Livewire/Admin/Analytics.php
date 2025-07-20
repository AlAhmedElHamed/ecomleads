<?php

namespace App\Livewire\Admin;

use App\Models\Lead;
use App\Models\Team;
use App\Models\User;
use App\Models\Campaign;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class Analytics extends Component
{
    public $dateRange = '7days';
    public $refreshInterval = 300;

    #[Computed]
    public function leadMetrics()
    {
        return Cache::remember('admin.analytics.leads.' . $this->dateRange, $this->refreshInterval, function () {
            $query = Lead::query();
            
            if ($this->dateRange !== 'all') {
                $query->where('created_at', '>=', now()->sub($this->dateRange));
            }

            return [
                'total' => $query->count(),
                'qualified' => $query->where('status', 'qualified')->count(),
                'conversion_rate' => $this->calculateConversionRate(),
                'sources' => $this->getLeadSources(),
            ];
        });
    }

    #[Computed]
    public function campaignMetrics()
    {
        return Cache::remember('admin.analytics.campaigns.' . $this->dateRange, $this->refreshInterval, function () {
            $query = Campaign::query();
            
            if ($this->dateRange !== 'all') {
                $query->where('created_at', '>=', now()->sub($this->dateRange));
            }

            return [
                'total' => $query->count(),
                'active' => $query->where('status', 'active')->count(),
                'total_budget' => $query->sum('budget'),
                'performance' => $this->getCampaignPerformance(),
            ];
        });
    }

    #[Computed]
    public function teamMetrics()
    {
        return Cache::remember('admin.analytics.teams.' . $this->dateRange, $this->refreshInterval, function () {
            return [
                'total' => Team::count(),
                'active' => Team::has('users')->count(),
                'performance' => $this->getTeamPerformance(),
                'distribution' => $this->getTeamDistribution(),
            ];
        });
    }

    #[Computed]
    public function revenueMetrics()
    {
        return Cache::remember('admin.analytics.revenue.' . $this->dateRange, $this->refreshInterval, function () {
            return [
                'total' => $this->calculateTotalRevenue(),
                'average_deal_size' => $this->calculateAverageDealSize(),
                'projected' => $this->calculateProjectedRevenue(),
                'trends' => $this->getRevenueTrends(),
            ];
        });
    }

    protected function calculateConversionRate()
    {
        $total = Lead::where('created_at', '>=', now()->sub($this->dateRange))->count();
        $converted = Lead::where('created_at', '>=', now()->sub($this->dateRange))
            ->where('status', 'qualified')
            ->count();

        return $total > 0 ? round(($converted / $total) * 100, 2) : 0;
    }

    protected function getLeadSources()
    {
        return Lead::where('created_at', '>=', now()->sub($this->dateRange))
            ->select('source', DB::raw('count(*) as total'))
            ->groupBy('source')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
    }

    protected function getCampaignPerformance()
    {
        return DB::table('marketing_campaigns')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->select('name', 'budget', DB::raw('(SELECT COUNT(*) FROM leads WHERE campaign_id = marketing_campaigns.id) as leads'))
            ->orderByDesc('leads')
            ->limit(5)
            ->get()
            ->map(function ($campaign) {
                $campaign->cost_per_lead = $campaign->leads > 0 
                    ? round($campaign->budget / $campaign->leads, 2) 
                    : 0;
                return $campaign;
            });
    }

    protected function getTeamPerformance()
    {
        return Team::select('teams.*')
            ->addSelect(DB::raw('(
                SELECT COUNT(*) 
                FROM leads 
                INNER JOIN marketing_campaigns ON marketing_campaigns.id = leads.campaign_id 
                WHERE teams.id = marketing_campaigns.team_id 
                AND leads.created_at >= ? 
                AND leads.deleted_at IS NULL 
                AND marketing_campaigns.deleted_at IS NULL
            ) as leads_count'))
            ->addBinding(now()->sub($this->dateRange), 'select')
            ->whereNull('teams.deleted_at')
            ->orderByDesc('leads_count')
            ->limit(5)
            ->get();
    }

    protected function getTeamDistribution()
    {
        return Team::withCount('users')
            ->orderByDesc('users_count')
            ->limit(5)
            ->get();
    }

    protected function calculateTotalRevenue()
    {
        // Implement based on your revenue tracking logic
        return 0;
    }

    protected function calculateAverageDealSize()
    {
        // Implement based on your deal tracking logic
        return 0;
    }

    protected function calculateProjectedRevenue()
    {
        // Implement based on your revenue projection logic
        return 0;
    }

    protected function getRevenueTrends()
    {
        // Implement based on your revenue tracking logic
        return collect();
    }

    public function render()
    {
        return view('livewire.admin.analytics', [
            'leadMetrics' => $this->leadMetrics,
            'campaignMetrics' => $this->campaignMetrics,
            'teamMetrics' => $this->teamMetrics,
            'revenueMetrics' => $this->revenueMetrics,
        ]);
    }
}
