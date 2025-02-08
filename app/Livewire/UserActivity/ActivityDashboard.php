<?php

namespace App\Livewire\UserActivity;

use App\Models\Team;
use App\Models\User;
use App\Services\UserActivityTrackingService;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ActivityDashboard extends Component
{
    use WithPagination;

    public $selectedTeam = null;
    public $selectedUser = null;
    public $dateRange = 'week';
    public $customStartDate = null;
    public $customEndDate = null;
    public $view = 'overview';
    public $chartType = 'hourly';
    
    protected $queryString = [
        'selectedTeam' => ['except' => ''],
        'selectedUser' => ['except' => ''],
        'dateRange' => ['except' => 'week'],
        'view' => ['except' => 'overview'],
    ];

    public function mount()
    {
        $this->customStartDate = now()->subWeek()->format('Y-m-d');
        $this->customEndDate = now()->format('Y-m-d');
    }

    public function getDateRange()
    {
        return match($this->dateRange) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'yesterday' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'week' => [now()->subWeek()->startOfDay(), now()->endOfDay()],
            'month' => [now()->subMonth()->startOfDay(), now()->endOfDay()],
            'custom' => [
                Carbon::parse($this->customStartDate)->startOfDay(),
                Carbon::parse($this->customEndDate)->endOfDay()
            ],
            default => [now()->subWeek()->startOfDay(), now()->endOfDay()],
        };
    }

    public function getActivityDataProperty()
    {
        [$startDate, $endDate] = $this->getDateRange();

        $service = app(UserActivityTrackingService::class);
        
        if ($this->selectedUser) {
            $user = User::find($this->selectedUser);
            $team = $this->selectedTeam ? Team::find($this->selectedTeam) : null;
            return $service->getActivitySummary($user, $team, $startDate, $endDate);
        }

        // If no user is selected, aggregate data for the whole team
        if ($this->selectedTeam) {
            $team = Team::find($this->selectedTeam);
            $summaries = [];
            foreach ($team->members as $member) {
                $summaries[] = $service->getActivitySummary($member, $team, $startDate, $endDate);
            }
            return $this->aggregateTeamSummaries($summaries);
        }

        return null;
    }

    public function getRecentActivitiesProperty()
    {
        $query = \App\Models\UserActivity::query()
            ->with(['user', 'team'])
            ->when($this->selectedTeam, fn($q) => $q->where('team_id', $this->selectedTeam))
            ->when($this->selectedUser, fn($q) => $q->where('user_id', $this->selectedUser));

        [$startDate, $endDate] = $this->getDateRange();
        $query->whereBetween('started_at', [$startDate, $endDate]);

        return $query->latest('started_at')->paginate(10);
    }

    public function getActiveSessionsProperty()
    {
        return \App\Models\UserSession::query()
            ->with(['user', 'team'])
            ->when($this->selectedTeam, fn($q) => $q->where('team_id', $this->selectedTeam))
            ->when($this->selectedUser, fn($q) => $q->where('user_id', $this->selectedUser))
            ->active()
            ->get();
    }

    protected function aggregateTeamSummaries(array $summaries): array
    {
        if (empty($summaries)) {
            return [];
        }

        $result = [
            'total_activities' => 0,
            'total_duration' => 0,
            'total_sessions' => 0,
            'activity_breakdown' => [],
            'section_durations' => [],
            'hourly_pattern' => array_fill(0, 24, 0),
            'most_active_sections' => [],
            'most_common_activities' => [],
            'peak_hours' => [],
        ];

        foreach ($summaries as $summary) {
            $result['total_activities'] += $summary['total_activities'];
            $result['total_duration'] += $summary['total_duration'];
            $result['total_sessions'] += $summary['total_sessions'];

            // Aggregate arrays
            foreach (['activity_breakdown', 'section_durations'] as $key) {
                foreach ($summary[$key] as $k => $v) {
                    if (!isset($result[$key][$k])) {
                        $result[$key][$k] = 0;
                    }
                    $result[$key][$k] += $v;
                }
            }

            // Aggregate hourly pattern
            foreach ($summary['hourly_pattern'] as $hour => $count) {
                $result['hourly_pattern'][$hour] += $count;
            }
        }

        // Calculate averages and top items
        $result['average_session_duration'] = $result['total_sessions'] > 0
            ? $result['total_duration'] / $result['total_sessions']
            : 0;

        // Sort and limit aggregated data
        arsort($result['activity_breakdown']);
        arsort($result['section_durations']);
        
        $result['most_active_sections'] = array_slice($result['section_durations'], 0, 5, true);
        $result['most_common_activities'] = array_slice($result['activity_breakdown'], 0, 5, true);

        // Calculate peak hours
        arsort($result['hourly_pattern']);
        $peakHours = array_slice($result['hourly_pattern'], 0, 3, true);
        $result['peak_hours'] = array_map(function($count, $hour) {
            return [
                'hour' => (int) $hour,
                'formatted_hour' => sprintf('%02d:00', $hour),
                'activity_count' => $count,
            ];
        }, $peakHours, array_keys($peakHours));

        return $result;
    }

    public function render()
    {
        return view('livewire.user-activity.activity-dashboard', [
            'teams' => Team::all(),
            'users' => $this->selectedTeam
                ? Team::find($this->selectedTeam)->members
                : User::all(),
            'activityData' => $this->activityData,
            'recentActivities' => $this->recentActivities,
            'activeSessions' => $this->activeSessions,
        ]);
    }
}
