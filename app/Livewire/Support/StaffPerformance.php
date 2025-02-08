<?php

namespace App\Livewire\Support;

use App\Models\SupportStaffPerformance;
use App\Models\Team;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class StaffPerformance extends Component
{
    use WithPagination;

    public $team;
    public $selectedStaff = null;
    public $dateRange = 'week';
    public $customStartDate = null;
    public $customEndDate = null;
    public $metric = 'tickets';
    public $perPage = 10;

    protected $queryString = [
        'dateRange' => ['except' => 'week'],
        'metric' => ['except' => 'tickets'],
        'perPage' => ['except' => 10],
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->customStartDate = now()->startOfWeek()->format('Y-m-d');
        $this->customEndDate = now()->endOfWeek()->format('Y-m-d');
    }

    public function getDateRangeOptions()
    {
        return [
            'today' => 'Today',
            'week' => 'This Week',
            'month' => 'This Month',
            'quarter' => 'This Quarter',
            'year' => 'This Year',
            'custom' => 'Custom Range',
        ];
    }

    public function getMetricOptions()
    {
        return [
            'tickets' => 'Tickets Handled/Resolved',
            'response_time' => 'Response Time',
            'resolution_time' => 'Resolution Time',
            'satisfaction' => 'Customer Satisfaction',
            'resolution_rate' => 'Resolution Rate',
        ];
    }

    public function updatedDateRange()
    {
        if ($this->dateRange !== 'custom') {
            $dates = $this->getDateRangeValues();
            $this->customStartDate = $dates['start'];
            $this->customEndDate = $dates['end'];
        }
    }

    protected function getDateRangeValues()
    {
        $now = now();
        
        return match($this->dateRange) {
            'today' => [
                'start' => $now->format('Y-m-d'),
                'end' => $now->format('Y-m-d'),
            ],
            'week' => [
                'start' => $now->startOfWeek()->format('Y-m-d'),
                'end' => $now->endOfWeek()->format('Y-m-d'),
            ],
            'month' => [
                'start' => $now->startOfMonth()->format('Y-m-d'),
                'end' => $now->endOfMonth()->format('Y-m-d'),
            ],
            'quarter' => [
                'start' => $now->startOfQuarter()->format('Y-m-d'),
                'end' => $now->endOfQuarter()->format('Y-m-d'),
            ],
            'year' => [
                'start' => $now->startOfYear()->format('Y-m-d'),
                'end' => $now->endOfYear()->format('Y-m-d'),
            ],
            default => [
                'start' => $this->customStartDate,
                'end' => $this->customEndDate,
            ],
        };
    }

    public function getPerformanceData()
    {
        $dates = $this->getDateRangeValues();
        
        $query = SupportStaffPerformance::query()
            ->forTeam($this->team->id)
            ->forDateRange($dates['start'], $dates['end']);

        if ($this->selectedStaff) {
            $query->forUser($this->selectedStaff);
        }

        $performances = $query->get();

        return $performances->groupBy('user_id')
            ->map(function ($userPerformances) {
                $user = User::find($userPerformances->first()->user_id);
                
                return [
                    'user' => $user,
                    'metrics' => [
                        'tickets_handled' => $userPerformances->sum('tickets_handled'),
                        'tickets_resolved' => $userPerformances->sum('tickets_resolved'),
                        'average_response_time' => $userPerformances->avg('average_response_time'),
                        'average_resolution_time' => $userPerformances->avg('average_resolution_time'),
                        'customer_satisfaction_score' => $userPerformances->avg('customer_satisfaction_score'),
                        'resolution_rate' => $userPerformances->avg('resolution_rate'),
                    ],
                    'trend' => $this->calculateTrend($userPerformances),
                    'details' => $userPerformances,
                ];
            });
    }

    protected function calculateTrend($performances)
    {
        if ($performances->count() < 2) {
            return 'stable';
        }

        $metric = match($this->metric) {
            'tickets' => 'tickets_resolved',
            'response_time' => 'average_response_time',
            'resolution_time' => 'average_resolution_time',
            'satisfaction' => 'customer_satisfaction_score',
            'resolution_rate' => 'resolution_rate',
        };

        $values = $performances->sortBy('date')->pluck($metric)->toArray();
        $firstHalf = array_slice($values, 0, floor(count($values) / 2));
        $secondHalf = array_slice($values, floor(count($values) / 2));

        $firstAvg = array_sum($firstHalf) / count($firstHalf);
        $secondAvg = array_sum($secondHalf) / count($secondHalf);

        $change = (($secondAvg - $firstAvg) / $firstAvg) * 100;

        return match(true) {
            $change > 5 => 'improving',
            $change < -5 => 'declining',
            default => 'stable',
        };
    }

    public function getSupportStaff()
    {
        return $this->team->members()
            ->whereHas('roles', function ($query) {
                $query->where('name', 'support');
            })
            ->get();
    }

    public function render()
    {
        return view('livewire.support.staff-performance', [
            'performanceData' => $this->getPerformanceData(),
            'supportStaff' => $this->getSupportStaff(),
            'dateRangeOptions' => $this->getDateRangeOptions(),
            'metricOptions' => $this->getMetricOptions(),
        ]);
    }
}
