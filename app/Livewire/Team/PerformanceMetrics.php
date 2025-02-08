<?php

namespace App\Livewire\Team;

use App\Models\Team;
use App\Models\Lead;
use App\Models\Task;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class PerformanceMetrics extends Component
{
    public Team $team;
    public string $timeframe = 'this_month';
    public array $metrics = [];
    public array $trends = [];
    public array $memberMetrics = [];

    protected $queryString = [
        'timeframe' => ['except' => 'this_month'],
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->loadMetrics();
    }

    public function loadMetrics()
    {
        $cacheKey = "team_metrics:{$this->team->id}:{$this->timeframe}";
        
        $data = Cache::remember($cacheKey, now()->addMinutes(5), function () {
            return [
                'metrics' => $this->calculateMetrics(),
                'trends' => $this->calculateTrends(),
                'memberMetrics' => $this->calculateMemberMetrics(),
            ];
        });

        $this->metrics = $data['metrics'];
        $this->trends = $data['trends'];
        $this->memberMetrics = $data['memberMetrics'];
    }

    protected function getDateRange(): array
    {
        $now = now();
        
        return match($this->timeframe) {
            'today' => [
                'start' => $now->startOfDay(),
                'end' => $now->clone()->endOfDay(),
                'previous_start' => $now->clone()->subDay()->startOfDay(),
                'previous_end' => $now->clone()->subDay()->endOfDay(),
            ],
            'this_week' => [
                'start' => $now->startOfWeek(),
                'end' => $now->clone()->endOfWeek(),
                'previous_start' => $now->clone()->subWeek()->startOfWeek(),
                'previous_end' => $now->clone()->subWeek()->endOfWeek(),
            ],
            'this_month' => [
                'start' => $now->startOfMonth(),
                'end' => $now->clone()->endOfMonth(),
                'previous_start' => $now->clone()->subMonth()->startOfMonth(),
                'previous_end' => $now->clone()->subMonth()->endOfMonth(),
            ],
            default => [
                'start' => $now->startOfMonth(),
                'end' => $now->clone()->endOfMonth(),
                'previous_start' => $now->clone()->subMonth()->startOfMonth(),
                'previous_end' => $now->clone()->subMonth()->endOfMonth(),
            ],
        };
    }

    protected function calculateMetrics(): array
    {
        $dateRange = $this->getDateRange();
        
        // Current period metrics
        $currentLeads = Lead::where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
        
        $currentTasks = Task::where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);

        $currentMetrics = [
            'total_leads' => $currentLeads->count(),
            'converted_leads' => $currentLeads->where('status', 'converted')->count(),
            'total_tasks' => $currentTasks->count(),
            'completed_tasks' => $currentTasks->where('status', 'completed')->count(),
            'avg_response_time' => $currentLeads->whereNotNull('first_response_at')
                ->avg(DB::raw('TIMESTAMPDIFF(SECOND, created_at, first_response_at)')) ?? 0,
        ];

        // Previous period metrics for comparison
        $previousLeads = Lead::where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['previous_start'], $dateRange['previous_end']]);
        
        $previousTasks = Task::where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['previous_start'], $dateRange['previous_end']]);

        $previousMetrics = [
            'total_leads' => $previousLeads->count(),
            'converted_leads' => $previousLeads->where('status', 'converted')->count(),
            'total_tasks' => $previousTasks->count(),
            'completed_tasks' => $previousTasks->where('status', 'completed')->count(),
            'avg_response_time' => $previousLeads->whereNotNull('first_response_at')
                ->avg(DB::raw('TIMESTAMPDIFF(SECOND, created_at, first_response_at)')) ?? 0,
        ];

        // Calculate percentage changes
        $changes = [];
        foreach ($currentMetrics as $key => $value) {
            $previous = $previousMetrics[$key];
            $changes[$key] = $previous > 0 ? (($value - $previous) / $previous) * 100 : 0;
        }

        // Calculate additional metrics
        $currentMetrics['conversion_rate'] = $currentMetrics['total_leads'] > 0 
            ? ($currentMetrics['converted_leads'] / $currentMetrics['total_leads']) * 100 
            : 0;
        
        $currentMetrics['task_completion_rate'] = $currentMetrics['total_tasks'] > 0 
            ? ($currentMetrics['completed_tasks'] / $currentMetrics['total_tasks']) * 100 
            : 0;

        return [
            'current' => $currentMetrics,
            'previous' => $previousMetrics,
            'changes' => $changes,
        ];
    }

    protected function calculateTrends(): array
    {
        $dateRange = $this->getDateRange();
        
        // Get daily metrics
        $dailyMetrics = Lead::where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_leads'),
                DB::raw('SUM(CASE WHEN status = "converted" THEN 1 ELSE 0 END) as converted_leads'),
                DB::raw('AVG(TIMESTAMPDIFF(SECOND, created_at, first_response_at)) as avg_response_time')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $taskMetrics = Task::where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_tasks'),
                DB::raw('SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_tasks')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'leads' => $dailyMetrics,
            'tasks' => $taskMetrics,
        ];
    }

    protected function calculateMemberMetrics(): array
    {
        $dateRange = $this->getDateRange();
        
        return $this->team->users()
            ->with(['leads' => function ($query) use ($dateRange) {
                $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
            }, 'tasks' => function ($query) use ($dateRange) {
                $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
            }])
            ->get()
            ->map(function ($member) {
                $totalLeads = $member->leads->count();
                $convertedLeads = $member->leads->where('status', 'converted')->count();
                $totalTasks = $member->tasks->count();
                $completedTasks = $member->tasks->where('status', 'completed')->count();

                return [
                    'member' => $member,
                    'metrics' => [
                        'total_leads' => $totalLeads,
                        'converted_leads' => $convertedLeads,
                        'conversion_rate' => $totalLeads > 0 ? ($convertedLeads / $totalLeads) * 100 : 0,
                        'total_tasks' => $totalTasks,
                        'completed_tasks' => $completedTasks,
                        'task_completion_rate' => $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0,
                        'avg_response_time' => $member->leads->whereNotNull('first_response_at')
                            ->avg(fn($lead) => $lead->first_response_at->diffInSeconds($lead->created_at)) ?? 0,
                    ],
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.team.performance-metrics');
    }
}
