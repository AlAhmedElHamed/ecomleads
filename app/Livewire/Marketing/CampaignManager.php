<?php

namespace App\Livewire\Marketing;

use App\Models\Campaign;
use App\Models\Team;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class CampaignManager extends Component
{
    use WithPagination;

    public Team $team;
    public ?Campaign $editingCampaign = null;
    public array $filters = [
        'status' => '',
        'platform' => '',
        'dateRange' => '',
    ];

    protected $rules = [
        'editingCampaign.name' => 'required|string|max:255',
        'editingCampaign.platform' => 'required|string',
        'editingCampaign.budget' => 'required|numeric|min:0',
        'editingCampaign.start_date' => 'required|date',
        'editingCampaign.end_date' => 'required|date|after:start_date',
        'editingCampaign.status' => 'required|in:draft,active,paused,completed',
    ];

    public function mount(Team $team)
    {
        if (!auth()->user()->can('manage_campaigns', $team)) {
            abort(403);
        }
        $this->team = $team;
    }

    public function createCampaign()
    {
        if (!auth()->user()->can('create_campaigns', $this->team)) {
            abort(403);
        }
        $this->editingCampaign = new Campaign();
        $this->editingCampaign->team_id = $this->team->id;
        $this->dispatch('open-modal', 'campaign-form');
    }

    public function editCampaign(Campaign $campaign)
    {
        if (!auth()->user()->can('manage_campaigns', $this->team)) {
            abort(403);
        }
        $this->editingCampaign = $campaign;
        $this->dispatch('open-modal', 'campaign-form');
    }

    public function saveCampaign()
    {
        if (!auth()->user()->can('manage_campaigns', $this->team)) {
            abort(403);
        }
        $this->validate();
        $this->editingCampaign->save();
        $this->dispatch('close-modal', 'campaign-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Campaign saved successfully'),
        ]);
    }

    public function toggleCampaignStatus(Campaign $campaign)
    {
        if (!auth()->user()->can('manage_campaigns', $this->team)) {
            abort(403);
        }
        $campaign->status = $campaign->status === 'active' ? 'paused' : 'active';
        $campaign->save();
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Campaign status updated'),
        ]);
    }

    public function render()
    {
        $campaigns = Campaign::query()
            ->where('team_id', $this->team->id)
            ->when($this->filters['status'], fn($query, $status) => 
                $query->where('status', $status)
            )
            ->when($this->filters['platform'], fn($query, $platform) => 
                $query->where('platform', $platform)
            )
            ->when($this->filters['dateRange'], function($query, $dateRange) {
                [$start, $end] = explode(' - ', $dateRange);
                return $query->whereBetween('start_date', [$start, $end]);
            })
            ->withCount('leads')
            ->withSum('budgetLogs', 'amount')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $metrics = [
            'total_budget' => DB::table('campaigns')
                ->where('team_id', $this->team->id)
                ->sum('budget'),
            'active_campaigns' => DB::table('campaigns')
                ->where('team_id', $this->team->id)
                ->where('status', 'active')
                ->count(),
            'total_leads' => DB::table('leads')
                ->whereIn('campaign_id', Campaign::where('team_id', $this->team->id)->pluck('id'))
                ->count(),
        ];

        return view('livewire.marketing.campaign-manager', [
            'campaigns' => $campaigns,
            'metrics' => $metrics,
        ]);
    }
}
