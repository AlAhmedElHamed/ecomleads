<?php

namespace App\Services\Reports;

use App\Models\UserActivity;
use App\Models\UserActivityMetric;
use App\Models\ReportTemplate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ActivitiesReportService
{
    public function fetchData(ReportTemplate $template, array $filterValues): array
    {
        return match ($template->category) {
            'engagement' => $this->fetchEngagementData($filterValues),
            'performance' => $this->fetchPerformanceData($filterValues),
            'trends' => $this->fetchTrendsData($filterValues),
            'comparison' => $this->fetchComparisonData($filterValues),
            default => throw new \InvalidArgumentException("Unsupported activities report category: {$template->category}"),
        };
    }

    protected function fetchEngagementData(array $filterValues): array
    {
        return UserActivity::query()
            ->select([
                DB::raw('DATE(created_at) as date'),
                'type',
                DB::raw('COUNT(DISTINCT user_id) as unique_users'),
                DB::raw('COUNT(*) as total_activities'),
                DB::raw('AVG(duration) as avg_duration'),
                DB::raw('SUM(CASE WHEN result = "success" THEN 1 ELSE 0 END) as successful_activities')
            ])
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('created_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('created_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('team_id', $filterValues['team_id']);
            })
            ->when(isset($filterValues['activity_type']), function (Builder $query) use ($filterValues) {
                $query->where('type', $filterValues['activity_type']);
            })
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get()
            ->map(function ($row) {
                $row->success_rate = $row->total_activities > 0 ? 
                    ($row->successful_activities / $row->total_activities) * 100 : 0;
                $row->activities_per_user = $row->unique_users > 0 ? 
                    $row->total_activities / $row->unique_users : 0;
                return $row;
            })
            ->toArray();
    }

    protected function fetchPerformanceData(array $filterValues): array
    {
        return UserActivityMetric::query()
            ->select([
                'user_id',
                'users.name as user_name',
                'teams.name as team_name',
                DB::raw('COUNT(DISTINCT user_activity_metrics.session_id) as total_sessions'),
                DB::raw('SUM(user_activity_metrics.duration) as total_duration'),
                DB::raw('AVG(user_activity_metrics.duration) as avg_session_duration'),
                DB::raw('COUNT(DISTINCT DATE(user_activity_metrics.created_at)) as active_days'),
                DB::raw('SUM(user_activity_metrics.actions_count) as total_actions'),
                DB::raw('AVG(user_activity_metrics.actions_count) as avg_actions_per_session')
            ])
            ->join('users', 'user_activity_metrics.user_id', '=', 'users.id')
            ->join('teams', 'user_activity_metrics.team_id', '=', 'teams.id')
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('user_activity_metrics.created_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('user_activity_metrics.created_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('user_activity_metrics.team_id', $filterValues['team_id']);
            })
            ->groupBy('user_id', 'users.name', 'teams.name')
            ->orderByDesc('total_actions')
            ->get()
            ->map(function ($row) {
                $row->actions_per_minute = $row->total_duration > 0 ? 
                    ($row->total_actions / ($row->total_duration / 60)) : 0;
                return $row;
            })
            ->toArray();
    }

    protected function fetchTrendsData(array $filterValues): array
    {
        return UserActivityMetric::query()
            ->select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('COUNT(DISTINCT user_id) as unique_users'),
                DB::raw('COUNT(DISTINCT session_id) as total_sessions'),
                DB::raw('SUM(duration) as total_duration'),
                DB::raw('SUM(actions_count) as total_actions')
            ])
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('created_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('created_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('team_id', $filterValues['team_id']);
            })
            ->groupBy('date', 'hour')
            ->orderBy('date')
            ->orderBy('hour')
            ->get()
            ->map(function ($row) {
                $row->avg_session_duration = $row->total_sessions > 0 ? 
                    $row->total_duration / $row->total_sessions : 0;
                $row->actions_per_session = $row->total_sessions > 0 ? 
                    $row->total_actions / $row->total_sessions : 0;
                return $row;
            })
            ->toArray();
    }

    protected function fetchComparisonData(array $filterValues): array
    {
        $currentPeriodStart = Carbon::parse($filterValues['date_from'] ?? now()->subMonth());
        $currentPeriodEnd = Carbon::parse($filterValues['date_to'] ?? now());
        $previousPeriodStart = $currentPeriodStart->copy()->subDays($currentPeriodStart->diffInDays($currentPeriodEnd));
        $previousPeriodEnd = $currentPeriodStart->copy()->subDay();

        $query = UserActivityMetric::query()
            ->select([
                'teams.name as team_name',
                DB::raw('COUNT(DISTINCT user_activity_metrics.user_id) as unique_users'),
                DB::raw('COUNT(DISTINCT user_activity_metrics.session_id) as total_sessions'),
                DB::raw('SUM(user_activity_metrics.duration) as total_duration'),
                DB::raw('SUM(user_activity_metrics.actions_count) as total_actions'),
                DB::raw('CASE 
                    WHEN user_activity_metrics.created_at >= ? THEN "current"
                    ELSE "previous"
                END as period', [$currentPeriodStart])
            ])
            ->join('teams', 'user_activity_metrics.team_id', '=', 'teams.id')
            ->where(function ($query) use ($previousPeriodStart, $currentPeriodEnd) {
                $query->whereBetween('user_activity_metrics.created_at', [
                    $previousPeriodStart,
                    $currentPeriodEnd
                ]);
            })
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('user_activity_metrics.team_id', $filterValues['team_id']);
            })
            ->groupBy('teams.name', 'period')
            ->orderBy('teams.name')
            ->orderBy('period');

        $results = $query->get();
        
        return collect($results)
            ->groupBy('team_name')
            ->map(function ($periods) {
                $current = $periods->firstWhere('period', 'current') ?? new \stdClass();
                $previous = $periods->firstWhere('period', 'previous') ?? new \stdClass();
                
                return [
                    'team_name' => $periods->first()->team_name,
                    'current_period' => [
                        'unique_users' => $current->unique_users ?? 0,
                        'total_sessions' => $current->total_sessions ?? 0,
                        'total_duration' => $current->total_duration ?? 0,
                        'total_actions' => $current->total_actions ?? 0,
                    ],
                    'previous_period' => [
                        'unique_users' => $previous->unique_users ?? 0,
                        'total_sessions' => $previous->total_sessions ?? 0,
                        'total_duration' => $previous->total_duration ?? 0,
                        'total_actions' => $previous->total_actions ?? 0,
                    ],
                    'changes' => [
                        'unique_users' => $this->calculateChange(
                            $previous->unique_users ?? 0,
                            $current->unique_users ?? 0
                        ),
                        'total_sessions' => $this->calculateChange(
                            $previous->total_sessions ?? 0,
                            $current->total_sessions ?? 0
                        ),
                        'total_duration' => $this->calculateChange(
                            $previous->total_duration ?? 0,
                            $current->total_duration ?? 0
                        ),
                        'total_actions' => $this->calculateChange(
                            $previous->total_actions ?? 0,
                            $current->total_actions ?? 0
                        ),
                    ],
                ];
            })
            ->values()
            ->toArray();
    }

    protected function calculateChange(float $previous, float $current): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return (($current - $previous) / $previous) * 100;
    }
}
