<?php

declare(strict_types=1);

namespace App\Livewire\Team;

use App\Models\Campaign;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class Performance extends Component
{
    use WithPagination;

    public $dateRange = 'month';
    public $selectedMember = null;

    #[Title('Performance Metrics')]
    public function mount()
    {
        $this->selectedMember = Auth::id();
    }

    public function getROIMetrics()
    {
        return [
            'overall' => $this->calculateOverallROI(),
            'channel' => $this->calculateChannelROI(),
            'campaign' => $this->calculateCampaignROI(),
            'trends' => $this->calculateROITrends(),
        ];
    }

    public function getCampaignMetrics()
    {
        return [
            'cpl' => $this->calculateCPL(),
            'cpc' => $this->calculateCPC(),
            'conversion_rates' => $this->calculateConversionRates(),
            'engagement' => $this->calculateEngagementMetrics(),
            'trends' => $this->calculatePerformanceTrends(),
        ];
    }

    public function getTeamMetrics()
    {
        return [
            'lead_generation' => $this->calculateLeadGenerationMetrics(),
            'conversion_success' => $this->calculateConversionSuccess(),
            'response_time' => $this->calculateResponseTime(),
            'activity_score' => $this->calculateActivityScore(),
            'rankings' => $this->calculatePerformanceRankings(),
        ];
    }

    public function render()
    {
        return view('livewire.team.performance', [
            'roiMetrics' => $this->getROIMetrics(),
            'campaignMetrics' => $this->getCampaignMetrics(),
            'teamMetrics' => $this->getTeamMetrics(),
            'teamMembers' => User::where('current_team_id', Auth::user()->currentTeam->id)->get(),
        ])->layout('layouts.app');
    }
}
