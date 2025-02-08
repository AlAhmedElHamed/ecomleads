<?php

namespace App\Livewire\Team;

use App\Models\Team;
use App\Models\User;
use App\Models\Activity;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class MemberActivity extends Component
{
    use WithPagination;

    public Team $team;
    public string $timeframe = 'today';
    public ?string $memberId = null;
    public string $activityType = '';
    public array $summary = [];
    public array $trends = [];

    protected $queryString = [
        'timeframe' => ['except' => 'today'],
        'memberId' => ['except' => ''],
        'activityType' => ['except' => ''],
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->loadActivityData();
    }

    public function loadActivityData()
    {
        $cacheKey = "member_activity:{$this->team->id}:{$this->timeframe}:{$this->memberId}:{$this->activityType}";
        
        $data = Cache::remember($cacheKey, now()->addMinutes(5), function () {
            return [
                'summary' => $this->calculateActivitySummary(),
                'trends' => $this->calculateActivityTrends(),
            ];
        });

        $this->summary = $data['summary'];
        $this->trends = $data['trends'];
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

    protected function calculateActivitySummary(): array
    {
        $dateRange = $this->getDateRange();
        $query = Activity::query()
            ->where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->when($this->memberId, fn($q) => $q->where('causer_id', $this->memberId))
            ->when($this->activityType, fn($q) => $q->where('type', $this->activityType));

        $totalActivities = $query->count();
        $activeMembers = $query->distinct('causer_id')->count('causer_id');
        $activityTypes = $query->select('type', DB::raw('count(*) as count'))
            ->groupBy('type')
            ->orderByDesc('count')
            ->get();

        $mostActiveMembers = $query->select('causer_id', DB::raw('count(*) as count'))
            ->groupBy('causer_id')
            ->orderByDesc('count')
            ->limit(5)
            ->with('causer')
            ->get()
            ->map(fn($activity) => [
                'user' => $activity->causer,
                'count' => $activity->count,
            ]);

        return [
            'total_activities' => $totalActivities,
            'active_members' => $activeMembers,
            'activity_types' => $activityTypes,
            'most_active_members' => $mostActiveMembers,
        ];
    }

    protected function calculateActivityTrends(): array
    {
        $dateRange = $this->getDateRange();
        $query = Activity::query()
            ->where('team_id', $this->team->id)
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->when($this->memberId, fn($q) => $q->where('causer_id', $this->memberId))
            ->when($this->activityType, fn($q) => $q->where('type', $this->activityType));

        $trends = $query->select(
                DB::raw('DATE(created_at) as date'),
                'type',
                DB::raw('count(*) as count')
            )
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get()
            ->groupBy('date')
            ->map(function ($activities) {
                return $activities->pluck('count', 'type')->toArray();
            });

        return $trends->toArray();
    }

    public function getTeamMembersProperty()
    {
        return $this->team->users()
            ->orderBy('name')
            ->get();
    }

    public function getActivityTypesProperty()
    {
        return Activity::where('team_id', $this->team->id)
            ->select('type')
            ->distinct()
            ->pluck('type');
    }

    public function render()
    {
        $activities = Activity::query()
            ->where('team_id', $this->team->id)
            ->when($this->memberId, fn($q) => $q->where('causer_id', $this->memberId))
            ->when($this->activityType, fn($q) => $q->where('type', $this->activityType))
            ->with(['causer', 'subject'])
            ->latest()
            ->paginate(10);

        return view('livewire.team.member-activity', [
            'activities' => $activities,
        ]);
    }
}
