<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Lead;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use App\Traits\WithErrorBoundary;

class Metrics extends Component
{
    use WithErrorBoundary;

    public $selectedRange = '7d';
    public $ranges = [
        '24h' => 'Last 24 Hours',
        '7d' => 'Last 7 Days',
        '30d' => 'Last 30 Days',
        '90d' => 'Last 90 Days'
    ];

    #[Computed]
    public function metrics()
    {
        return Cache::remember('dashboard.metrics.' . $this->selectedRange, 300, function () {
            $endDate = now();
            $startDate = match($this->selectedRange) {
                '24h' => now()->subDay(),
                '7d' => now()->subDays(7),
                '30d' => now()->subDays(30),
                '90d' => now()->subDays(90),
                default => now()->subDays(7)
            };

            $totalLeads = Lead::whereBetween('created_at', [$startDate, $endDate])->count();
            $convertedLeads = Lead::where('status', 'converted')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
            $conversionRate = $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 2) : 0;

            $activeCampaigns = Campaign::where('status', 'active')->count();
            $totalRevenue = Lead::where('status', 'converted')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('value');

            return [
                [
                    'title' => 'Total Leads',
                    'value' => number_format($totalLeads),
                    'change' => $this->calculateChange('leads', $startDate, $endDate),
                    'icon' => 'users'
                ],
                [
                    'title' => 'Conversion Rate',
                    'value' => $conversionRate . '%',
                    'change' => $this->calculateChange('conversion', $startDate, $endDate),
                    'icon' => 'chart-bar'
                ],
                [
                    'title' => 'Active Campaigns',
                    'value' => number_format($activeCampaigns),
                    'change' => $this->calculateChange('campaigns', $startDate, $endDate),
                    'icon' => 'megaphone'
                ],
                [
                    'title' => 'Revenue',
                    'value' => '$' . number_format($totalRevenue, 2),
                    'change' => $this->calculateChange('revenue', $startDate, $endDate),
                    'icon' => 'currency-dollar'
                ]
            ];
        });
    }

    private function calculateChange(string $metric, Carbon $startDate, Carbon $endDate): array
    {
        $previousStartDate = (clone $startDate)->subDays($endDate->diffInDays($startDate));
        $previousEndDate = (clone $startDate)->subDay();

        $current = match($metric) {
            'leads' => Lead::whereBetween('created_at', [$startDate, $endDate])->count(),
            'conversion' => $this->getConversionRate($startDate, $endDate),
            'campaigns' => Campaign::where('status', 'active')->count(),
            'revenue' => Lead::where('status', 'converted')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('value'),
            default => 0
        };

        $previous = match($metric) {
            'leads' => Lead::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count(),
            'conversion' => $this->getConversionRate($previousStartDate, $previousEndDate),
            'campaigns' => Campaign::where('status', 'active')
                ->where('created_at', '<', $startDate)
                ->count(),
            'revenue' => Lead::where('status', 'converted')
                ->whereBetween('created_at', [$previousStartDate, $previousEndDate])
                ->sum('value'),
            default => 0
        };

        $percentageChange = $previous > 0 
            ? round((($current - $previous) / $previous) * 100, 1)
            : 0;

        return [
            'value' => $percentageChange,
            'trend' => $percentageChange >= 0 ? 'up' : 'down'
        ];
    }

    private function getConversionRate(Carbon $startDate, Carbon $endDate): float
    {
        $totalLeads = Lead::whereBetween('created_at', [$startDate, $endDate])->count();
        $convertedLeads = Lead::where('status', 'converted')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        return $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 2) : 0;
    }

    public function mount()
    {
        $this->listen();
    }

    public function listen()
    {
        $this->dispatch('echo:private-metrics,metrics.updated', function ($event) {
            $this->metrics = $event['metrics'];
        });
    }

    public function refreshMetrics()
    {
        Cache::forget('dashboard.metrics.' . $this->selectedRange);
        $metrics = $this->metrics();
        event(new \App\Events\MetricsUpdated($metrics));
        return $metrics;
    }

    public function updatedSelectedRange()
    {
        $this->refreshMetrics();
    }

    public function render()
    {
        return view('livewire.admin.dashboard.metrics');
    }
}
