<?php

namespace App\Livewire\Team;

use App\Models\Team;
use App\Models\User;
use App\Models\Lead;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class LeadDistribution extends Component
{
    use WithPagination;

    public Team $team;
    public string $timeframe = 'this_month';
    public ?string $memberId = null;
    public string $source = '';
    public array $metrics = [];
    public array $distribution = [];

    protected $queryString = [
        'timeframe' => ['except' => 'this_month'],
        'memberId' => ['except' => ''],
        'source' => ['except' => ''],
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->loadDistributionData();
    }

    public function loadDistributionData()
    {
        $cacheKey = "lead_distribution:{$this->team->id}:{$this->timeframe}:{$this->memberId}:{$this->source}";
        
        $data = Cache::remember($cacheKey, now()->addMinutes(5), function () {
            return [
                'metrics' => $this->calculateMetrics(),
                'distribution' => $this->calculateDistribution(),
            ];
        });

        $this->metrics = $data['metrics'];
        $this->distribution = $data['distribution'];
    }

    protected function getDateRange(): array
    {
        $now = now();
        
        return match($this->timeframe) {
            'today' => [
                'start' => $now->startOfDay(),
                'end' => $now->clone()->endOfDay(),
            ],
            'this_week' => [
                'start' => $now->startOfWeek(),
                'end' => $now->clone()->endOfWeek(),
            ],
            'last_week' => [
                'start' => $now->subWeek()->startOfWeek(),
                'end' => $now->clone()->endOfWeek(),
            ],
            'this_month' => [
                'start' => $now->startOfMonth(),
                'end' => $now->clone()->endOfMonth(),
            ],
            default => [
                'start' => $now->subDays(30),
                'end' => $now,
            ],
        };
    }

    protected function calculateMetrics(): array
    {
        $dateRange = $this->getDateRange();
        $query = Lead::query()
            ->where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->when($this->memberId, fn($q) => $q->where('assigned_to', $this->memberId))
            ->when($this->source, fn($q) => $q->where('source', $this->source));

        $totalLeads = $query->count();
        $assignedLeads = $query->whereNotNull('assigned_to')->count();
        $convertedLeads = $query->where('status', 'converted')->count();
        $averageResponseTime = $query->whereNotNull('first_response_at')
            ->avg(DB::raw('TIMESTAMPDIFF(SECOND, created_at, first_response_at)')) ?? 0;

        $leadsBySource = $query->select('source', DB::raw('count(*) as count'))
            ->groupBy('source')
            ->orderByDesc('count')
            ->get();

        return [
            'total_leads' => $totalLeads,
            'assigned_leads' => $assignedLeads,
            'converted_leads' => $convertedLeads,
            'conversion_rate' => $totalLeads > 0 ? ($convertedLeads / $totalLeads) * 100 : 0,
            'avg_response_time' => $averageResponseTime,
            'leads_by_source' => $leadsBySource,
        ];
    }

    protected function calculateDistribution(): array
    {
        $dateRange = $this->getDateRange();
        $query = Lead::query()
            ->where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->when($this->source, fn($q) => $q->where('source', $this->source));

        // Get distribution by team member
        $byMember = $query->select(
                'assigned_to',
                DB::raw('count(*) as total'),
                DB::raw('sum(case when status = "converted" then 1 else 0 end) as converted'),
                DB::raw('avg(TIMESTAMPDIFF(SECOND, created_at, first_response_at)) as avg_response_time')
            )
            ->whereNotNull('assigned_to')
            ->groupBy('assigned_to')
            ->with('assignee')
            ->get()
            ->map(function ($item) {
                return [
                    'member' => $item->assignee,
                    'total' => $item->total,
                    'converted' => $item->converted,
                    'conversion_rate' => ($item->total > 0) ? ($item->converted / $item->total) * 100 : 0,
                    'avg_response_time' => $item->avg_response_time,
                ];
            });

        // Get daily distribution
        $daily = $query->select(
                DB::raw('DATE(created_at) as date'),
                'assigned_to',
                DB::raw('count(*) as count')
            )
            ->groupBy('date', 'assigned_to')
            ->orderBy('date')
            ->get()
            ->groupBy('date');

        return [
            'by_member' => $byMember,
            'daily' => $daily,
        ];
    }

    public function getTeamMembersProperty()
    {
        return $this->team->users()
            ->whereHas('roles', fn($q) => 
                $q->whereIn('name', ['sales_rep', 'sales_manager'])
            )
            ->orderBy('name')
            ->get();
    }

    public function getLeadSourcesProperty()
    {
        return Lead::where('team_id', $this->team->id)
            ->select('source')
            ->distinct()
            ->pluck('source');
    }

    public function render()
    {
        $leads = Lead::query()
            ->where('team_id', $this->team->id)
            ->when($this->memberId, fn($q) => $q->where('assigned_to', $this->memberId))
            ->when($this->source, fn($q) => $q->where('source', $this->source))
            ->with(['assignee'])
            ->latest()
            ->paginate(10);

        return view('livewire.team.lead-distribution', [
            'leads' => $leads,
        ])->layout('layouts.app');
    }
}
