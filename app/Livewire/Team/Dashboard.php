<?php

namespace App\Livewire\Team;

use App\Models\Team;
use App\Models\Campaign;
use App\Models\Lead;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public Team $team;

    public function mount()
    {
        $this->team = Auth::user()->currentTeam;
    }

    public function getTeamMetrics()
    {
        return [
            'total_campaigns' => Campaign::where('team_id', $this->team->id)->count(),
            'active_campaigns' => Campaign::where('team_id', $this->team->id)
                ->where('status', 'active')
                ->count(),
            'total_leads' => Lead::where('team_id', $this->team->id)->count(),
            'conversion_rate' => Lead::where('team_id', $this->team->id)
                ->where('converted', true)
                ->count() / max(1, Lead::where('team_id', $this->team->id)->count()) * 100,
            'total_spend' => Campaign::where('team_id', $this->team->id)
                ->sum('budget'),
            'team_members' => $this->team->users()->count(),
        ];
    }

    public function getRecentCampaigns()
    {
        return $this->team->campaigns()
            ->with(['user'])
            ->latest()
            ->take(5)
            ->get();
    }

    public function getTeamPerformance()
    {
        $teamId = $this->team->id;
        $thirtyDaysAgo = now()->subDays(30);
        $today = now();

        $sql = "
            WITH daily_stats AS (
                SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as campaigns,
                    SUM(budget) as spend
                FROM marketing_campaigns
                WHERE team_id = ?
                AND created_at BETWEEN ? AND ?
                GROUP BY DATE(created_at)
            )
            SELECT 
                d.date,
                d.campaigns,
                d.spend,
                COUNT(DISTINCT l.id) as leads
            FROM daily_stats d
            LEFT JOIN marketing_campaigns mc ON DATE(mc.created_at) = d.date AND mc.team_id = ?
            LEFT JOIN leads l ON l.campaign_id = mc.id
            GROUP BY d.date, d.campaigns, d.spend
            ORDER BY d.date ASC
        ";

        return DB::select($sql, [$teamId, $thirtyDaysAgo, $today, $teamId]);
    }

    public function getLeadGrowth()
    {
        return DB::table('leads')
            ->join('marketing_campaigns', 'marketing_campaigns.id', '=', 'leads.campaign_id')
            ->select([
                DB::raw('DATE(leads.created_at) as date'),
                DB::raw('COUNT(*) as count')
            ])
            ->where('marketing_campaigns.team_id', $this->team->id)
            ->whereBetween('leads.created_at', [now()->subDays(30), now()])
            ->whereNull('leads.deleted_at')
            ->whereNull('marketing_campaigns.deleted_at')
            ->groupBy(DB::raw('DATE(leads.created_at)'))
            ->orderBy('date')
            ->get();
    }

    public function getTeamMembers()
    {
        return $this->team->users()
            ->with('roles')
            ->withCount([
                'ownedCampaigns' => function($query) {
                    $query->where('team_id', $this->team->id);
                },
                'ownedLeads' => function($query) {
                    $query->whereHas('campaign', function($q) {
                        $q->where('team_id', $this->team->id);
                    });
                }
            ])
            ->get();
    }

    public function render()
    {
        return view('livewire.team.dashboard', [
            'metrics' => $this->getTeamMetrics(),
            'performance' => $this->getTeamPerformance(),
            'recentMembers' => $this->getTeamMembers(),
            'recentCampaigns' => $this->getRecentCampaigns(),
            'leadGrowth' => $this->getLeadGrowth(),
        ])->layout(\App\View\Components\AppLayout::class);
    }
}
