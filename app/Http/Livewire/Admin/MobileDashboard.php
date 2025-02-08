<?php

namespace App\Http\Livewire\Admin;

use App\Http\Livewire\Traits\WithMobileErrorHandling;
use App\Models\Campaign;
use App\Models\Lead;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class MobileDashboard extends Component
{
    use WithMobileErrorHandling;

    public $totalLeads = 0;
    public $totalRevenue = 0;
    public $recentLeads = [];
    public $activeCampaigns = [];

    public function mount()
    {
        $this->loadDashboardData();
    }

    public function loadDashboardData()
    {
        $this->wrapAction(function () {
            // Load total leads with caching
            $this->totalLeads = Cache::remember('mobile_dashboard_total_leads', 300, function () {
                return Lead::count();
            });

            // Load total revenue with caching
            $this->totalRevenue = Cache::remember('mobile_dashboard_total_revenue', 300, function () {
                return Lead::sum('value');
            });

            // Load recent leads
            $this->recentLeads = $this->wrapQuery(function () {
                return Lead::latest()
                    ->take(5)
                    ->get();
            }, collect());

            // Load active campaigns
            $this->activeCampaigns = $this->wrapQuery(function () {
                return Campaign::where('status', 'active')
                    ->withCount('leads')
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(function ($campaign) {
                        $campaign->progress = $this->calculateCampaignProgress($campaign);
                        return $campaign;
                    });
            }, collect());
        });
    }

    protected function calculateCampaignProgress($campaign)
    {
        if ($campaign->target_leads <= 0) {
            return 0;
        }

        $progress = ($campaign->leads_count / $campaign->target_leads) * 100;
        return min(round($progress), 100);
    }

    public function refresh()
    {
        $this->wrapAction(function () {
            Cache::forget('mobile_dashboard_total_leads');
            Cache::forget('mobile_dashboard_total_revenue');
            $this->loadDashboardData();
            $this->dispatchBrowserEvent('dashboard-refreshed');
        });
    }

    public function create()
    {
        return redirect()->route('leads.create');
    }

    public function createCampaign()
    {
        return redirect()->route('campaigns.create');
    }

    public function render()
    {
        return view('mobile.dashboard')
            ->layout('layouts.mobile');
    }
}
