<?php

namespace App\Livewire\Support;

use App\Models\Team;
use App\Models\User;
use App\Models\Ticket;
use Livewire\Component;
use Livewire\WithPagination;
use App\Services\SupportPerformanceService;
use Illuminate\Support\Facades\Cache;

class TeamPerformance extends Component
{
    use WithPagination;

    public Team $team;
    public string $timeframe = 'this_month';
    public array $metrics = [];
    public array $trends = [];
    public array $teamMembers = [];
    public array $insights = [];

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
        $cacheKey = "team_performance:{$this->team->id}:{$this->timeframe}";
        
        $data = Cache::remember($cacheKey, now()->addMinutes(5), function () {
            $service = new SupportPerformanceService();
            
            $dateRange = $this->getDateRange();
            $performance = $service->getTeamPerformance($this->team, $dateRange['start'], $dateRange['end']);
            
            return [
                'metrics' => $this->calculateTeamMetrics($performance),
                'trends' => $this->calculateTeamTrends($performance),
                'members' => $this->calculateMemberPerformance($performance),
                'insights' => $this->generateInsights($performance),
            ];
        });

        $this->metrics = $data['metrics'];
        $this->trends = $data['trends'];
        $this->teamMembers = $data['members'];
        $this->insights = $data['insights'];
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
            'last_month' => [
                'start' => $now->subMonth()->startOfMonth(),
                'end' => $now->clone()->endOfMonth(),
            ],
            'this_year' => [
                'start' => $now->startOfYear(),
                'end' => $now->clone()->endOfYear(),
            ],
            default => [
                'start' => $now->subDays(30),
                'end' => $now,
            ],
        };
    }

    protected function calculateTeamMetrics($performance): array
    {
        return [
            'total_tickets' => $performance->sum('metrics.tickets_handled'),
            'resolved_tickets' => $performance->sum('metrics.tickets_resolved'),
            'avg_response_time' => $performance->avg('metrics.average_response_time'),
            'avg_resolution_time' => $performance->avg('metrics.average_resolution_time'),
            'satisfaction_score' => $performance->avg('metrics.customer_satisfaction_score'),
            'resolution_rate' => $performance->avg('metrics.resolution_rate'),
        ];
    }

    protected function calculateTeamTrends($performance): array
    {
        $trends = [];
        foreach ($performance as $userId => $data) {
            foreach ($data['details'] as $detail) {
                $date = $detail->date;
                $trends[$date] = $trends[$date] ?? [
                    'tickets' => 0,
                    'response_time' => [],
                    'satisfaction' => [],
                ];
                
                $trends[$date]['tickets'] += $detail->tickets_handled;
                $trends[$date]['response_time'][] = $detail->average_response_time;
                $trends[$date]['satisfaction'][] = $detail->customer_satisfaction_score;
            }
        }

        // Calculate averages for each day
        foreach ($trends as &$trend) {
            $trend['response_time'] = array_sum($trend['response_time']) / count($trend['response_time']);
            $trend['satisfaction'] = array_sum($trend['satisfaction']) / count($trend['satisfaction']);
        }

        return $trends;
    }

    protected function calculateMemberPerformance($performance): array
    {
        return $performance->map(function ($data, $userId) {
            $user = User::find($userId);
            return [
                'name' => $user->name,
                'photo' => $user->profile_photo_url,
                'metrics' => $data['metrics'],
                'trend' => $data['trend'],
            ];
        })->toArray();
    }

    protected function generateInsights($performance): array
    {
        $insights = [];
        
        // Top performers
        $topResolvers = collect($this->teamMembers)
            ->sortByDesc('metrics.tickets_resolved')
            ->take(3);
            
        if ($topResolvers->isNotEmpty()) {
            $insights[] = [
                'type' => 'success',
                'title' => __('Top Performers'),
                'description' => __('Top ticket resolvers this period: ') . 
                    $topResolvers->pluck('name')->join(', ', ' and '),
            ];
        }

        // Response time improvements
        $avgResponseTime = $performance->avg('metrics.average_response_time');
        if ($avgResponseTime < 30 * 60) { // Less than 30 minutes
            $insights[] = [
                'type' => 'success',
                'title' => __('Great Response Time'),
                'description' => __('Team is maintaining excellent response times under 30 minutes!'),
            ];
        }

        // Areas for improvement
        $lowSatisfaction = collect($this->teamMembers)
            ->where('metrics.customer_satisfaction_score', '<', 4.0)
            ->count();
            
        if ($lowSatisfaction > 0) {
            $insights[] = [
                'type' => 'warning',
                'title' => __('Satisfaction Alert'),
                'description' => __(':count team members have satisfaction scores below 4.0', ['count' => $lowSatisfaction]),
            ];
        }

        return $insights;
    }

    public function render()
    {
        return view('livewire.support.team-performance');
    }
}
