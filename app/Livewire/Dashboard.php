<?php

namespace App\Livewire;

use App\Models\Lead;
use App\Models\Campaign;
use App\Models\LeadForm;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public function getTotalLeadsCount()
    {
        return Lead::count();
    }

    public function getLeadsByStatus()
    {
        return Lead::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();
    }

    public function getActiveCampaignsCount()
    {
        return Campaign::where('status', true)->count();
    }

    public function getLeadFormsCount()
    {
        return LeadForm::count();
    }

    public function getRecentLeads()
    {
        return Lead::with('user')
            ->latest()
            ->take(5)
            ->get();
    }

    public function getLeadsTrend()
    {
        return Lead::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->whereBetween('created_at', [now()->subDays(7), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();
    }

    public function render()
    {
        return view('livewire.dashboard', [
            'totalLeads' => $this->getTotalLeadsCount(),
            'leadsByStatus' => $this->getLeadsByStatus(),
            'activeCampaigns' => $this->getActiveCampaignsCount(),
            'leadForms' => $this->getLeadFormsCount(),
            'recentLeads' => $this->getRecentLeads(),
            'leadsTrend' => $this->getLeadsTrend(),
        ])->layout('components.layouts.app');
    }
}
