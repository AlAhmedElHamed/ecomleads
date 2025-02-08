<?php

namespace App\Livewire\Campaigns;

use App\Models\Campaign;
use App\Services\CampaignMonitoringService;
use Livewire\Component;
use Livewire\Attributes\On;

class CampaignMonitor extends Component
{
    public Campaign $campaign;
    public $metrics = [];
    public $insights = [];
    public $alerts = [];
    public $topSegments = [];
    public $suggestions = [];
    public $showAlertsOnly = false;
    public $selectedMetric = 'cvr';
    public $refreshInterval = 30; // seconds

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
        $this->refreshData();
    }

    public function getListeners()
    {
        return [
            "echo-private:campaigns.{$this->campaign->id},CampaignMetricsUpdated" => 'handleMetricsUpdate',
            "echo-private:campaigns.{$this->campaign->id},CampaignAlertCreated" => 'handleNewAlert',
        ];
    }

    public function refreshData()
    {
        $service = app(CampaignMonitoringService::class);
        
        $this->metrics = $service->getRealtimeMetrics($this->campaign);
        $this->insights = $this->metrics['audience_insights'];
        $this->alerts = $this->metrics['performance_alerts'];
        $this->topSegments = $service->getTopPerformingSegments($this->campaign, $this->selectedMetric);
        $this->suggestions = $service->suggestAudienceOptimizations($this->campaign);

        $this->dispatch('dataRefreshed');
    }

    #[On('updateRefreshInterval')]
    public function updateRefreshInterval($seconds)
    {
        $this->refreshInterval = $seconds;
        $this->dispatch('refreshIntervalUpdated', $seconds);
    }

    public function handleMetricsUpdate($event)
    {
        $this->metrics = $event['metrics'];
        $this->dispatch('metricsUpdated');
    }

    public function handleNewAlert($event)
    {
        $this->alerts[] = $event['alert'];
        $this->dispatch('newAlertReceived');
    }

    public function toggleAlertsOnly()
    {
        $this->showAlertsOnly = !$this->showAlertsOnly;
    }

    public function updateSelectedMetric($metric)
    {
        $this->selectedMetric = $metric;
        $service = app(CampaignMonitoringService::class);
        $this->topSegments = $service->getTopPerformingSegments($this->campaign, $metric);
    }

    public function render()
    {
        return view('livewire.campaigns.monitor');
    }
}
