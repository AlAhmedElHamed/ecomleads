<?php

namespace App\Services;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class StaffPerformanceService
{
    private const CACHE_TTL = 3600; // 1 hour

    public function getStaffMetrics(User $staff, array $dateRange = null): array
    {
        $cacheKey = "staff_metrics:{$staff->id}:" . md5(json_encode($dateRange));
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($staff, $dateRange) {
            $tickets = $this->getTicketsQuery($staff, $dateRange)->get();
            
            return [
                'response_time' => $this->calculateAverageResponseTime($tickets),
                'resolution_time' => $this->calculateAverageResolutionTime($tickets),
                'satisfaction_rate' => $this->calculateSatisfactionRate($tickets),
                'tickets_resolved' => $this->getResolvedTicketsCount($tickets),
                'first_response_resolution' => $this->getFirstResponseResolutionRate($tickets),
                'reopened_tickets' => $this->getReopenedTicketsCount($tickets),
                'workload' => $this->calculateWorkload($tickets),
                'efficiency_score' => $this->calculateEfficiencyScore($tickets),
                'trends' => $this->calculateTrends($staff, $dateRange),
            ];
        });
    }

    public function getTeamPerformance(array $dateRange = null): Collection
    {
        return User::role('support')->get()->map(function ($staff) use ($dateRange) {
            return [
                'staff' => $staff,
                'metrics' => $this->getStaffMetrics($staff, $dateRange),
            ];
        });
    }

    public function getPerformanceRanking(array $metric, array $dateRange = null): Collection
    {
        $teamPerformance = $this->getTeamPerformance($dateRange);
        
        return $teamPerformance->sortByDesc(function ($staff) use ($metric) {
            return $staff['metrics'][$metric];
        });
    }

    public function generatePerformanceReport(User $staff, array $dateRange = null): array
    {
        $metrics = $this->getStaffMetrics($staff, $dateRange);
        $teamAverages = $this->calculateTeamAverages($dateRange);
        
        return [
            'metrics' => $metrics,
            'comparisons' => $this->compareWithTeamAverages($metrics, $teamAverages),
            'recommendations' => $this->generateRecommendations($metrics, $teamAverages),
            'goals' => $this->calculatePerformanceGoals($metrics, $teamAverages),
        ];
    }

    private function getTicketsQuery(User $staff, ?array $dateRange): \Illuminate\Database\Eloquent\Builder
    {
        $query = Ticket::where('assigned_to', $staff->id);
        
        if ($dateRange) {
            $query->whereBetween('created_at', [
                Carbon::parse($dateRange['start']),
                Carbon::parse($dateRange['end']),
            ]);
        }
        
        return $query;
    }

    private function calculateAverageResponseTime(Collection $tickets): float
    {
        return $tickets->whereNotNull('first_response_at')
            ->avg(function ($ticket) {
                return $ticket->first_response_at->diffInMinutes($ticket->created_at);
            }) ?? 0;
    }

    private function calculateAverageResolutionTime(Collection $tickets): float
    {
        return $tickets->whereNotNull('resolved_at')
            ->avg(function ($ticket) {
                return $ticket->resolved_at->diffInMinutes($ticket->created_at);
            }) ?? 0;
    }

    private function calculateSatisfactionRate(Collection $tickets): float
    {
        $ratedTickets = $tickets->whereNotNull('satisfaction_rating');
        if ($ratedTickets->isEmpty()) return 0;
        
        return ($ratedTickets->sum('satisfaction_rating') / ($ratedTickets->count() * 5)) * 100;
    }

    private function getResolvedTicketsCount(Collection $tickets): int
    {
        return $tickets->whereNotNull('resolved_at')->count();
    }

    private function getFirstResponseResolutionRate(Collection $tickets): float
    {
        $resolvedTickets = $tickets->whereNotNull('resolved_at');
        if ($resolvedTickets->isEmpty()) return 0;
        
        $firstResponseResolutions = $resolvedTickets->filter(function ($ticket) {
            return $ticket->responses_count === 1;
        });
        
        return ($firstResponseResolutions->count() / $resolvedTickets->count()) * 100;
    }

    private function getReopenedTicketsCount(Collection $tickets): int
    {
        return $tickets->where('reopened_count', '>', 0)->count();
    }

    private function calculateWorkload(Collection $tickets): array
    {
        $activeTickets = $tickets->whereNull('resolved_at')->count();
        $highPriorityTickets = $tickets->where('priority', 'high')->whereNull('resolved_at')->count();
        
        return [
            'active_tickets' => $activeTickets,
            'high_priority' => $highPriorityTickets,
            'workload_score' => $this->calculateWorkloadScore($activeTickets, $highPriorityTickets),
        ];
    }

    private function calculateWorkloadScore(int $activeTickets, int $highPriorityTickets): float
    {
        $baseScore = min($activeTickets * 10, 100);
        $priorityImpact = min($highPriorityTickets * 15, 50);
        
        return min($baseScore + $priorityImpact, 100);
    }

    private function calculateEfficiencyScore(Collection $tickets): float
    {
        if ($tickets->isEmpty()) return 0;
        
        $metrics = [
            'response_time' => $this->calculateAverageResponseTime($tickets),
            'resolution_time' => $this->calculateAverageResolutionTime($tickets),
            'satisfaction' => $this->calculateSatisfactionRate($tickets),
            'first_response_resolution' => $this->getFirstResponseResolutionRate($tickets),
        ];
        
        $weights = [
            'response_time' => 0.25,
            'resolution_time' => 0.25,
            'satisfaction' => 0.3,
            'first_response_resolution' => 0.2,
        ];
        
        $score = 0;
        foreach ($metrics as $key => $value) {
            $normalizedValue = $this->normalizeMetric($key, $value);
            $score += $normalizedValue * $weights[$key];
        }
        
        return min($score, 100);
    }

    private function normalizeMetric(string $metric, float $value): float
    {
        $ranges = [
            'response_time' => ['min' => 0, 'max' => 60, 'inverse' => true],
            'resolution_time' => ['min' => 0, 'max' => 480, 'inverse' => true],
            'satisfaction' => ['min' => 0, 'max' => 100, 'inverse' => false],
            'first_response_resolution' => ['min' => 0, 'max' => 100, 'inverse' => false],
        ];
        
        $range = $ranges[$metric];
        $normalized = ($value - $range['min']) / ($range['max'] - $range['min']);
        
        if ($range['inverse']) {
            $normalized = 1 - $normalized;
        }
        
        return $normalized * 100;
    }

    private function calculateTrends(User $staff, ?array $dateRange): array
    {
        $periods = $this->generateTimePeriods($dateRange);
        
        return collect($periods)->map(function ($period) use ($staff) {
            $tickets = $this->getTicketsQuery($staff, $period)->get();
            
            return [
                'period' => $period,
                'metrics' => [
                    'resolved_tickets' => $this->getResolvedTicketsCount($tickets),
                    'satisfaction_rate' => $this->calculateSatisfactionRate($tickets),
                    'efficiency_score' => $this->calculateEfficiencyScore($tickets),
                ],
            ];
        })->values()->all();
    }

    private function generateTimePeriods(?array $dateRange): array
    {
        if (!$dateRange) {
            $end = Carbon::now();
            $start = $end->copy()->subMonths(3);
        } else {
            $start = Carbon::parse($dateRange['start']);
            $end = Carbon::parse($dateRange['end']);
        }
        
        $periods = [];
        $current = $start->copy();
        
        while ($current->lt($end)) {
            $periodEnd = min($current->copy()->addWeek(), $end);
            $periods[] = [
                'start' => $current->toDateTimeString(),
                'end' => $periodEnd->toDateTimeString(),
            ];
            $current = $periodEnd;
        }
        
        return $periods;
    }

    private function calculateTeamAverages(?array $dateRange): array
    {
        $teamPerformance = $this->getTeamPerformance($dateRange);
        
        return [
            'response_time' => $teamPerformance->avg('metrics.response_time'),
            'resolution_time' => $teamPerformance->avg('metrics.resolution_time'),
            'satisfaction_rate' => $teamPerformance->avg('metrics.satisfaction_rate'),
            'efficiency_score' => $teamPerformance->avg('metrics.efficiency_score'),
        ];
    }

    private function compareWithTeamAverages(array $metrics, array $teamAverages): array
    {
        return collect($teamAverages)->map(function ($average, $metric) use ($metrics) {
            $difference = $metrics[$metric] - $average;
            $percentageDifference = $average > 0 ? ($difference / $average) * 100 : 0;
            
            return [
                'metric' => $metric,
                'staff_value' => $metrics[$metric],
                'team_average' => $average,
                'difference' => $difference,
                'percentage_difference' => $percentageDifference,
                'performance_level' => $this->determinePerformanceLevel($percentageDifference),
            ];
        })->values()->all();
    }

    private function determinePerformanceLevel(float $percentageDifference): string
    {
        if ($percentageDifference >= 20) return 'exceptional';
        if ($percentageDifference >= 5) return 'above_average';
        if ($percentageDifference >= -5) return 'average';
        if ($percentageDifference >= -20) return 'below_average';
        return 'needs_improvement';
    }

    private function generateRecommendations(array $metrics, array $teamAverages): array
    {
        $recommendations = [];
        
        foreach ($this->compareWithTeamAverages($metrics, $teamAverages) as $comparison) {
            if ($comparison['performance_level'] === 'needs_improvement') {
                $recommendations[] = $this->getRecommendation($comparison['metric']);
            }
        }
        
        return $recommendations;
    }

    private function getRecommendation(string $metric): array
    {
        $recommendations = [
            'response_time' => [
                'title' => 'Improve Response Time',
                'description' => 'Focus on responding to tickets more quickly by using response templates and prioritizing urgent tickets.',
                'actions' => [
                    'Review and organize response templates',
                    'Set up ticket prioritization system',
                    'Enable desktop notifications',
                ],
            ],
            'resolution_time' => [
                'title' => 'Enhance Resolution Speed',
                'description' => 'Work on resolving tickets more efficiently by improving troubleshooting skills and knowledge base usage.',
                'actions' => [
                    'Review common resolution paths',
                    'Update personal knowledge base',
                    'Practice time management',
                ],
            ],
            'satisfaction_rate' => [
                'title' => 'Boost Customer Satisfaction',
                'description' => 'Focus on improving customer interaction quality and ensuring thorough problem resolution.',
                'actions' => [
                    'Review customer feedback',
                    'Practice empathy in responses',
                    'Follow up on resolved tickets',
                ],
            ],
            'efficiency_score' => [
                'title' => 'Increase Overall Efficiency',
                'description' => 'Work on improving overall performance by balancing speed and quality.',
                'actions' => [
                    'Review workflow organization',
                    'Identify time-consuming tasks',
                    'Request additional training if needed',
                ],
            ],
        ];
        
        return $recommendations[$metric] ?? [
            'title' => 'General Improvement',
            'description' => 'Focus on overall performance improvement.',
            'actions' => ['Review performance metrics', 'Set personal goals', 'Seek feedback'],
        ];
    }

    private function calculatePerformanceGoals(array $metrics, array $teamAverages): array
    {
        return collect($teamAverages)->map(function ($average, $metric) use ($metrics) {
            $current = $metrics[$metric];
            $improvement = max($average - $current, 0);
            $goal = $current + ($improvement * 0.2); // Aim for 20% improvement towards team average
            
            return [
                'metric' => $metric,
                'current' => $current,
                'goal' => $goal,
                'improvement_needed' => $improvement,
                'timeline' => '30 days',
                'priority' => $this->calculateGoalPriority($current, $average),
            ];
        })->values()->all();
    }

    private function calculateGoalPriority(float $current, float $average): string
    {
        $percentageDifference = $average > 0 ? (($current - $average) / $average) * 100 : 0;
        
        if ($percentageDifference <= -20) return 'high';
        if ($percentageDifference <= -10) return 'medium';
        return 'low';
    }
}
