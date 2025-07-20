<?php

namespace App\Livewire\Marketing;

use App\Models\Team;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Services\RealTimeCacheService;

class Dashboard extends Component
{
    public Team $team;
    public $metrics = [];
    public $campaignPerformance = [];
    public $leadSources = [];
    public $recentCreatives = [];
    public $loading = true;
    protected $cacheService;
    
    protected $listeners = [
        'refreshDashboard' => '$refresh',
        'chartRendered' => 'onChartRendered'
    ];

    public function boot(RealTimeCacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    public function mount(Team $team)
    {
        if (!auth()->user()->can('view_campaigns', $team)) {
            abort(403);
        }
        $this->team = $team;
        $this->loadInitialData();
    }

    protected function loadInitialData()
    {
        if (!auth()->user()->can('view_analytics', $this->team)) {
            abort(403);
        }
        // Load only essential metrics first
        $this->metrics = $this->cacheService->getOrSet(
            "marketing_metrics_{$this->team->id}",
            fn() => $this->getMetrics(),
            300 // 5 minutes
        );
        
        $this->loading = false;
    }

    public function loadChartData()
    {
        if (!auth()->user()->can('view_analytics', $this->team)) {
            abort(403);
        }
        // Lazy load chart data
        $this->campaignPerformance = $this->cacheService->getOrSet(
            "campaign_performance_{$this->team->id}",
            fn() => $this->getCampaignPerformance(),
            300
        );

        $this->leadSources = $this->cacheService->getOrSet(
            "lead_sources_{$this->team->id}",
            fn() => $this->getLeadSources(),
            300
        );
    }

    public function loadCreatives()
    {
        // Lazy load creatives
        $this->recentCreatives = $this->cacheService->getOrSet(
            "recent_creatives_{$this->team->id}",
            fn() => $this->getRecentCreatives(),
            300
        );
    }

    protected function getMetrics()
    {
        return [
            'total_leads' => DB::table('leads')
                ->where('team_id', $this->team->id)
                ->count(),
            'conversion_rate' => DB::table('leads')
                ->where('team_id', $this->team->id)
                ->where('converted', true)
                ->count() / max(1, DB::table('leads')->where('team_id', $this->team->id)->count()) * 100,
            'active_campaigns' => DB::table('campaigns')
                ->where('team_id', $this->team->id)
                ->where('status', 'active')
                ->count(),
            'total_spend' => DB::table('campaigns')
                ->where('team_id', $this->team->id)
                ->sum('budget'),
        ];
    }

    protected function getCampaignPerformance()
    {
        return DB::table('campaigns')
            ->where('team_id', $this->team->id)
            ->where('status', 'active')
            ->select('name', DB::raw('(SELECT COUNT(*) FROM leads WHERE campaign_id = campaigns.id) as leads'))
            ->orderBy('leads', 'desc')
            ->limit(5)
            ->get();
    }

    protected function getLeadSources()
    {
        return DB::table('leads')
            ->where('team_id', $this->team->id)
            ->select('source', DB::raw('COUNT(*) as count'))
            ->groupBy('source')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();
    }

    protected function getRecentCreatives()
    {
        return DB::table('creatives')
            ->where('team_id', $this->team->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    public function onChartRendered($chartId)
    {
        // Track rendered charts to optimize re-renders
        $this->emit('chartReady', $chartId);
    }

    public function render()
    {
        return view('livewire.marketing.dashboard');
    }
}
