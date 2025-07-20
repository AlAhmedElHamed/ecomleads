<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\Team;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Analytics extends Component
{
    public $team;
    public $dateRange = '7days';
    public $platform = '';
    public $campaignId = '';
    
    protected $queryString = [
        'dateRange' => ['except' => '7days'],
        'platform' => ['except' => ''],
        'campaignId' => ['except' => ''],
    ];

    public function mount(Team $team)
    {
        if (!Auth::user()->can('viewTeamAnalytics', $team)) {
            abort(403);
        }

        $this->team = $team;
    }

    protected function getDateRange()
    {
        $end = Carbon::now();
        $start = match($this->dateRange) {
            '24hours' => Carbon::now()->subDay(),
            '7days' => Carbon::now()->subDays(7),
            '30days' => Carbon::now()->subDays(30),
            '90days' => Carbon::now()->subDays(90),
            'year' => Carbon::now()->subYear(),
            default => Carbon::now()->subDays(7),
        };

        return [$start, $end];
    }

    public function getSpendingStats()
    {
        [$start, $end] = $this->getDateRange();

        $query = $this->team->campaigns()
            ->where('status', 'active')
            ->whereBetween('start_date', [$start, $end]);

        if ($this->platform) {
            $query->where('platform', $this->platform);
        }

        if ($this->campaignId) {
            $query->where('id', $this->campaignId);
        }

        return [
            'total_budget' => $query->sum('budget'),
            'avg_daily_spend' => $query->avg('budget') / $start->diffInDays($end),
            'campaign_count' => $query->count(),
        ];
    }

    public function getPlatformBreakdown()
    {
        [$start, $end] = $this->getDateRange();

        return $this->team->campaigns()
            ->where('status', 'active')
            ->whereBetween('start_date', [$start, $end])
            ->groupBy('platform')
            ->select('platform', DB::raw('COUNT(*) as count'), DB::raw('SUM(budget) as total_spend'))
            ->get();
    }

    public function getDailySpending()
    {
        [$start, $end] = $this->getDateRange();

        $query = $this->team->campaigns()
            ->select(
                DB::raw('DATE(start_date) as date'),
                DB::raw('SUM(budget) as total_spend')
            )
            ->where('status', 'active')
            ->whereBetween('start_date', [$start, $end])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        if ($this->platform) {
            $query = $query->where('platform', $this->platform);
        }

        if ($this->campaignId) {
            $query = $query->where('id', $this->campaignId);
        }

        return $query;
    }

    public function getTopCampaigns()
    {
        [$start, $end] = $this->getDateRange();

        return $this->team->campaigns()
            ->select('id', 'name', 'platform', 'budget', 'status')
            ->where('status', 'active')
            ->whereBetween('start_date', [$start, $end])
            ->orderByDesc('budget')
            ->limit(5)
            ->get();
    }

    public function getActiveCampaigns()
    {
        return $this->team->campaigns()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
    }

    public function render()
    {
        return view('livewire.team.analytics', [
            'platformBreakdown' => $this->getPlatformBreakdown(),
            'spendingStats' => $this->getSpendingStats(),
            'campaigns' => $this->getActiveCampaigns(),
            'dateRanges' => [
                '24hours' => 'Last 24 Hours',
                '7days' => 'Last 7 Days',
                '30days' => 'Last 30 Days',
                '90days' => 'Last 90 Days',
                'year' => 'Last Year',
            ],
            'platforms' => [
                'facebook' => 'Facebook',
                'instagram' => 'Instagram',
                'tiktok' => 'TikTok',
                'google' => 'Google Ads',
                'linkedin' => 'LinkedIn',
                'twitter' => 'Twitter',
            ],
            'dailySpending' => $this->getDailySpending(),
            'topCampaigns' => $this->getTopCampaigns(),
        ])->layout(\App\View\Components\AppLayout::class);
    }
}
