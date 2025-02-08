<?php

namespace App\Livewire\Team;

use App\Models\Team;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TeamAnalytics extends Component
{
    use WithPagination;

    public Team $team;
    public $timeframe = '7days';
    public $selectedMetric = 'leads';

    protected $queryString = [
        'timeframe' => ['except' => '7days'],
        'selectedMetric' => ['except' => 'leads']
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function getTimeframeOptions()
    {
        return [
            '24hours' => 'Last 24 Hours',
            '7days' => 'Last 7 Days',
            '30days' => 'Last 30 Days',
            '90days' => 'Last 90 Days',
        ];
    }

    public function getMetricOptions()
    {
        return [
            'leads' => 'Lead Generation',
            'campaigns' => 'Campaign Performance',
            'conversions' => 'Conversion Rate',
            'costs' => 'Cost Analysis',
            'activity' => 'Team Activity',
        ];
    }

    protected function getDateRange()
    {
        $end = Carbon::now();
        
        switch ($this->timeframe) {
            case '24hours':
                $start = $end->copy()->subDay();
                break;
            case '30days':
                $start = $end->copy()->subDays(30);
                break;
            case '90days':
                $start = $end->copy()->subDays(90);
                break;
            default: // 7days
                $start = $end->copy()->subDays(7);
        }

        return [$start, $end];
    }

    public function getMetricData()
    {
        [$start, $end] = $this->getDateRange();

        switch ($this->selectedMetric) {
            case 'leads':
                return $this->getLeadsMetrics($start, $end);
            case 'campaigns':
                return $this->getCampaignMetrics($start, $end);
            case 'conversions':
                return $this->getConversionMetrics($start, $end);
            case 'costs':
                return $this->getCostMetrics($start, $end);
            case 'activity':
                return $this->getActivityMetrics($start, $end);
            default:
                return [];
        }
    }

    protected function getLeadsMetrics($start, $end)
    {
        return DB::table('leads')
            ->join('campaigns', 'leads.campaign_id', '=', 'campaigns.id')
            ->where('campaigns.team_id', $this->team->id)
            ->whereBetween('leads.created_at', [$start, $end])
            ->selectRaw('DATE(leads.created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'value' => $item->count,
                ];
            });
    }

    protected function getCampaignMetrics($start, $end)
    {
        return DB::table('campaigns')
            ->where('team_id', $this->team->id)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->map(function ($item) {
                return [
                    'label' => ucfirst($item->status),
                    'value' => $item->count,
                ];
            });
    }

    protected function getConversionMetrics($start, $end)
    {
        $data = DB::table('leads')
            ->join('campaigns', 'leads.campaign_id', '=', 'campaigns.id')
            ->where('campaigns.team_id', $this->team->id)
            ->whereBetween('leads.created_at', [$start, $end])
            ->selectRaw('
                COUNT(*) as total_leads,
                SUM(CASE WHEN leads.status = "converted" THEN 1 ELSE 0 END) as converted_leads
            ')
            ->first();

        $conversionRate = $data->total_leads > 0 
            ? round(($data->converted_leads / $data->total_leads) * 100, 2)
            : 0;

        return [
            [
                'label' => 'Total Leads',
                'value' => $data->total_leads,
            ],
            [
                'label' => 'Converted Leads',
                'value' => $data->converted_leads,
            ],
            [
                'label' => 'Conversion Rate',
                'value' => $conversionRate . '%',
            ],
        ];
    }

    protected function getCostMetrics($start, $end)
    {
        return DB::table('campaigns')
            ->where('team_id', $this->team->id)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('
                SUM(budget_spent) as total_spent,
                SUM(budget_limit) as total_budget,
                COUNT(DISTINCT id) as campaign_count
            ')
            ->get()
            ->map(function ($item) {
                $efficiency = $item->total_budget > 0 
                    ? round(($item->total_spent / $item->total_budget) * 100, 2)
                    : 0;

                return [
                    [
                        'label' => 'Total Spent',
                        'value' => '$' . number_format($item->total_spent, 2),
                    ],
                    [
                        'label' => 'Budget Utilization',
                        'value' => $efficiency . '%',
                    ],
                    [
                        'label' => 'Average Cost per Campaign',
                        'value' => '$' . number_format($item->campaign_count > 0 ? $item->total_spent / $item->campaign_count : 0, 2),
                    ],
                ];
            })
            ->first() ?? [];
    }

    protected function getActivityMetrics($start, $end)
    {
        return DB::table('activity_log')
            ->where('team_id', $this->team->id)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('
                causer_type,
                event,
                COUNT(*) as count
            ')
            ->groupBy('causer_type', 'event')
            ->orderByDesc('count')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'label' => ucfirst($item->event) . ' by ' . class_basename($item->causer_type),
                    'value' => $item->count,
                ];
            });
    }

    public function render()
    {
        return view('livewire.teams.team-analytics', [
            'metrics' => $this->getMetricData(),
        ]);
    }
}
