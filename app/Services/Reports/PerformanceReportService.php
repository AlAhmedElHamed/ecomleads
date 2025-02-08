<?php

namespace App\Services\Reports;

use App\Models\Lead;
use App\Models\UserActivity;
use App\Models\ReportTemplate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class PerformanceReportService
{
    public function fetchData(ReportTemplate $template, array $filterValues): array
    {
        return match ($template->category) {
            'team_metrics' => $this->fetchTeamMetricsData($filterValues),
            'user_metrics' => $this->fetchUserMetricsData($filterValues),
            'conversion_metrics' => $this->fetchConversionMetricsData($filterValues),
            'efficiency_metrics' => $this->fetchEfficiencyMetricsData($filterValues),
            default => throw new \InvalidArgumentException("Unsupported performance report category: {$template->category}"),
        };
    }

    protected function fetchTeamMetricsData(array $filterValues): array
    {
        return DB::table('teams')
            ->select([
                'teams.name as team_name',
                DB::raw('COUNT(DISTINCT leads.id) as total_leads'),
                DB::raw('COUNT(DISTINCT CASE WHEN leads.converted_at IS NOT NULL THEN leads.id END) as converted_leads'),
                DB::raw('SUM(leads.value) as total_value'),
                DB::raw('COUNT(DISTINCT user_activities.user_id) as active_users'),
                DB::raw('COUNT(DISTINCT user_activities.id) as total_activities'),
                DB::raw('AVG(CASE WHEN leads.converted_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, leads.created_at, leads.converted_at) END) as avg_conversion_time')
            ])
            ->leftJoin('leads', 'teams.id', '=', 'leads.team_id')
            ->leftJoin('user_activities', 'teams.id', '=', 'user_activities.team_id')
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('leads.created_at', '>=', Carbon::parse($filterValues['date_from']))
                    ->where('user_activities.created_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('leads.created_at', '<=', Carbon::parse($filterValues['date_to']))
                    ->where('user_activities.created_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->groupBy('teams.id', 'teams.name')
            ->get()
            ->map(function ($row) {
                $row->conversion_rate = $row->total_leads > 0 ? 
                    ($row->converted_leads / $row->total_leads) * 100 : 0;
                $row->value_per_lead = $row->total_leads > 0 ? 
                    $row->total_value / $row->total_leads : 0;
                $row->activities_per_user = $row->active_users > 0 ? 
                    $row->total_activities / $row->active_users : 0;
                return $row;
            })
            ->toArray();
    }

    protected function fetchUserMetricsData(array $filterValues): array
    {
        return DB::table('users')
            ->select([
                'users.name as user_name',
                'teams.name as team_name',
                DB::raw('COUNT(DISTINCT leads.id) as total_leads'),
                DB::raw('COUNT(DISTINCT CASE WHEN leads.converted_at IS NOT NULL THEN leads.id END) as converted_leads'),
                DB::raw('SUM(leads.value) as total_value'),
                DB::raw('COUNT(DISTINCT user_activities.id) as total_activities'),
                DB::raw('SUM(user_activities.duration) as total_activity_duration'),
                DB::raw('AVG(CASE WHEN leads.converted_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, leads.created_at, leads.converted_at) END) as avg_conversion_time')
            ])
            ->join('teams', 'users.current_team_id', '=', 'teams.id')
            ->leftJoin('leads', 'users.id', '=', 'leads.assigned_to')
            ->leftJoin('user_activities', 'users.id', '=', 'user_activities.user_id')
            ->when(isset($filterValues['date_from']), function (Builder $query) use ($filterValues) {
                $query->where('leads.created_at', '>=', Carbon::parse($filterValues['date_from']))
                    ->where('user_activities.created_at', '>=', Carbon::parse($filterValues['date_from']));
            })
            ->when(isset($filterValues['date_to']), function (Builder $query) use ($filterValues) {
                $query->where('leads.created_at', '<=', Carbon::parse($filterValues['date_to']))
                    ->where('user_activities.created_at', '<=', Carbon::parse($filterValues['date_to']));
            })
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('teams.id', $filterValues['team_id']);
            })
            ->groupBy('users.id', 'users.name', 'teams.name')
            ->get()
            ->map(function ($row) {
                $row->conversion_rate = $row->total_leads > 0 ? 
                    ($row->converted_leads / $row->total_leads) * 100 : 0;
                $row->value_per_lead = $row->total_leads > 0 ? 
                    $row->total_value / $row->total_leads : 0;
                $row->avg_activity_duration = $row->total_activities > 0 ? 
                    $row->total_activity_duration / $row->total_activities : 0;
                return $row;
            })
            ->toArray();
    }

    protected function fetchConversionMetricsData(array $filterValues): array
    {
        return DB::table('leads')
            ->select([
                DB::raw('DATE(created_at) as date'),
                'source',
                DB::raw('COUNT(*) as total_leads'),
                DB::raw('COUNT(CASE WHEN converted_at IS NOT NULL THEN 1 END) as converted_leads'),
                DB::raw('SUM(value) as total_value'),
                DB::raw('AVG(CASE WHEN converted_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, created_at, converted_at) END) as avg_conversion_time'),
                DB::raw('AVG(score) as avg_score')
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
            ->groupBy('date', 'source')
            ->orderBy('date')
            ->get()
            ->map(function ($row) {
                $row->conversion_rate = $row->total_leads > 0 ? 
                    ($row->converted_leads / $row->total_leads) * 100 : 0;
                $row->value_per_lead = $row->total_leads > 0 ? 
                    $row->total_value / $row->total_leads : 0;
                return $row;
            })
            ->toArray();
    }

    protected function fetchEfficiencyMetricsData(array $filterValues): array
    {
        $activities = DB::table('user_activities')
            ->select([
                'user_id',
                'type',
                DB::raw('COUNT(*) as activity_count'),
                DB::raw('SUM(duration) as total_duration'),
                DB::raw('COUNT(DISTINCT DATE(created_at)) as active_days')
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
            ->groupBy('user_id', 'type')
            ->get();

        $leads = DB::table('leads')
            ->select([
                'assigned_to as user_id',
                DB::raw('COUNT(*) as lead_count'),
                DB::raw('COUNT(CASE WHEN converted_at IS NOT NULL THEN 1 END) as converted_count'),
                DB::raw('SUM(value) as total_value')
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
            ->groupBy('assigned_to')
            ->get();

        return DB::table('users')
            ->select([
                'users.id as user_id',
                'users.name as user_name',
                'teams.name as team_name'
            ])
            ->join('teams', 'users.current_team_id', '=', 'teams.id')
            ->when(isset($filterValues['team_id']), function (Builder $query) use ($filterValues) {
                $query->where('teams.id', $filterValues['team_id']);
            })
            ->get()
            ->map(function ($user) use ($activities, $leads) {
                $userActivities = $activities->where('user_id', $user->user_id);
                $userLeads = $leads->firstWhere('user_id', $user->user_id);

                $totalDuration = $userActivities->sum('total_duration');
                $activeDays = $userActivities->max('active_days') ?? 0;
                $leadCount = $userLeads->lead_count ?? 0;
                $convertedCount = $userLeads->converted_count ?? 0;
                $totalValue = $userLeads->total_value ?? 0;

                return [
                    'user_name' => $user->user_name,
                    'team_name' => $user->team_name,
                    'activity_metrics' => [
                        'total_activities' => $userActivities->sum('activity_count'),
                        'total_duration' => $totalDuration,
                        'active_days' => $activeDays,
                        'activities_per_day' => $activeDays > 0 ? 
                            $userActivities->sum('activity_count') / $activeDays : 0,
                        'avg_duration_per_activity' => $userActivities->sum('activity_count') > 0 ? 
                            $totalDuration / $userActivities->sum('activity_count') : 0,
                    ],
                    'lead_metrics' => [
                        'total_leads' => $leadCount,
                        'converted_leads' => $convertedCount,
                        'conversion_rate' => $leadCount > 0 ? ($convertedCount / $leadCount) * 100 : 0,
                        'total_value' => $totalValue,
                        'value_per_lead' => $leadCount > 0 ? $totalValue / $leadCount : 0,
                    ],
                    'efficiency_metrics' => [
                        'leads_per_active_day' => $activeDays > 0 ? $leadCount / $activeDays : 0,
                        'conversions_per_active_day' => $activeDays > 0 ? $convertedCount / $activeDays : 0,
                        'value_per_active_day' => $activeDays > 0 ? $totalValue / $activeDays : 0,
                        'time_per_lead' => $leadCount > 0 ? $totalDuration / $leadCount : 0,
                    ],
                ];
            })
            ->toArray();
    }
}
