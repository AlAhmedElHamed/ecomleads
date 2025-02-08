<?php

namespace App\Services;

use App\Models\SupportStaffPerformance;
use App\Models\SupportTicket;
use App\Models\Team;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class SupportPerformanceService
{
    public function calculateDailyMetrics(User $user, Team $team, Carbon $date): void
    {
        $cacheKey = "support_metrics:{$user->id}:{$team->id}:{$date->format('Y-m-d')}";
        
        if (Cache::has($cacheKey)) {
            return;
        }

        $tickets = $this->getTicketsForDate($user, $team, $date);
        $metrics = $this->calculateMetrics($tickets);
        
        SupportStaffPerformance::updateOrCreate(
            [
                'user_id' => $user->id,
                'team_id' => $team->id,
                'date' => $date->format('Y-m-d'),
            ],
            $metrics
        );

        Cache::put($cacheKey, true, now()->addHours(1));
    }

    public function getTeamPerformance(Team $team, Carbon $startDate, Carbon $endDate): Collection
    {
        return SupportStaffPerformance::query()
            ->forTeam($team->id)
            ->forDateRange($startDate, $endDate)
            ->get()
            ->groupBy('user_id')
            ->map(function ($performances) {
                return [
                    'metrics' => [
                        'tickets_handled' => $performances->sum('tickets_handled'),
                        'tickets_resolved' => $performances->sum('tickets_resolved'),
                        'average_response_time' => $performances->avg('average_response_time'),
                        'average_resolution_time' => $performances->avg('average_resolution_time'),
                        'customer_satisfaction_score' => $performances->avg('customer_satisfaction_score'),
                        'resolution_rate' => $performances->avg('resolution_rate'),
                    ],
                    'trend' => $this->calculateTrend($performances),
                    'details' => $performances,
                ];
            });
    }

    protected function getTicketsForDate(User $user, Team $team, Carbon $date): Collection
    {
        return SupportTicket::query()
            ->where('assigned_to', $user->id)
            ->where('team_id', $team->id)
            ->whereDate('created_at', $date)
            ->with(['feedback'])
            ->get();
    }

    protected function calculateMetrics(Collection $tickets): array
    {
        $responseTimes = $tickets->map->first_response_time->filter()->values();
        $resolutionTimes = $tickets->map->resolution_time->filter()->values();
        $satisfactionScores = $tickets->pluck('feedback.rating')->filter()->values();

        return [
            'tickets_handled' => $tickets->count(),
            'tickets_resolved' => $tickets->where('status', 'resolved')->count(),
            'average_response_time' => $responseTimes->avg() ?? 0,
            'average_resolution_time' => $resolutionTimes->avg() ?? 0,
            'customer_satisfaction_score' => $satisfactionScores->avg() ?? 0,
            'first_response_time' => $responseTimes->min() ?? 0,
            'resolution_rate' => $tickets->count() > 0 
                ? ($tickets->where('status', 'resolved')->count() / $tickets->count()) * 100 
                : 0,
            'response_times' => $responseTimes->toArray(),
            'resolution_times' => $resolutionTimes->toArray(),
            'satisfaction_scores' => $satisfactionScores->toArray(),
        ];
    }

    protected function calculateTrend(Collection $performances): string
    {
        if ($performances->count() < 2) {
            return 'stable';
        }

        $metrics = ['tickets_resolved', 'average_response_time', 'customer_satisfaction_score'];
        $trends = collect($metrics)->map(function ($metric) use ($performances) {
            $values = $performances->sortBy('date')->pluck($metric)->toArray();
            $firstHalf = array_slice($values, 0, floor(count($values) / 2));
            $secondHalf = array_slice($values, floor(count($values) / 2));

            $firstAvg = array_sum($firstHalf) / count($firstHalf);
            $secondAvg = array_sum($secondHalf) / count($secondHalf);

            return $secondAvg <=> $firstAvg;
        });

        $trendSum = $trends->sum();

        return match(true) {
            $trendSum > 0 => 'improving',
            $trendSum < 0 => 'declining',
            default => 'stable',
        };
    }

    public function getTeamMetricsSummary(Team $team, Carbon $startDate, Carbon $endDate): array
    {
        $performances = SupportStaffPerformance::query()
            ->forTeam($team->id)
            ->forDateRange($startDate, $endDate)
            ->get();

        return [
            'total_tickets_handled' => $performances->sum('tickets_handled'),
            'total_tickets_resolved' => $performances->sum('tickets_resolved'),
            'average_response_time' => $performances->avg('average_response_time'),
            'average_resolution_time' => $performances->avg('average_resolution_time'),
            'average_satisfaction_score' => $performances->avg('customer_satisfaction_score'),
            'average_resolution_rate' => $performances->avg('resolution_rate'),
            'best_performing_staff' => $this->getBestPerformingStaff($performances),
            'areas_for_improvement' => $this->getAreasForImprovement($performances),
        ];
    }

    protected function getBestPerformingStaff(Collection $performances): array
    {
        $byStaff = $performances->groupBy('user_id');

        return [
            'fastest_response' => $byStaff->map(fn ($p) => [
                'user_id' => $p->first()->user_id,
                'time' => $p->avg('average_response_time'),
            ])->sortBy('time')->first(),
            'highest_satisfaction' => $byStaff->map(fn ($p) => [
                'user_id' => $p->first()->user_id,
                'score' => $p->avg('customer_satisfaction_score'),
            ])->sortByDesc('score')->first(),
            'most_resolved' => $byStaff->map(fn ($p) => [
                'user_id' => $p->first()->user_id,
                'count' => $p->sum('tickets_resolved'),
            ])->sortByDesc('count')->first(),
        ];
    }

    protected function getAreasForImprovement(Collection $performances): array
    {
        $areas = [];

        $avgResponseTime = $performances->avg('average_response_time');
        $avgResolutionTime = $performances->avg('average_resolution_time');
        $avgSatisfaction = $performances->avg('customer_satisfaction_score');

        if ($avgResponseTime > 3600) { // 1 hour
            $areas[] = 'response_time';
        }

        if ($avgResolutionTime > 86400) { // 24 hours
            $areas[] = 'resolution_time';
        }

        if ($avgSatisfaction < 4.0) {
            $areas[] = 'customer_satisfaction';
        }

        return $areas;
    }
}
