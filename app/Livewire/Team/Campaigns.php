<?php

namespace App\Livewire\Team;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Team;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;

class Campaigns extends Component
{
    use WithPagination;

    public $team;
    public $search = '';
    public $status = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $showCreateForm = false;
    public $showEditForm = false;
    public $perPage = 10;

    public $newCampaign = [
        'name' => '',
        'description' => '',
        'platform' => '',
        'budget' => '',
        'start_date' => '',
        'end_date' => '',
        'status' => 'draft'
    ];

    public $editingCampaign = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'perPage' => ['except' => 10],
    ];

    protected $rules = [
        'newCampaign.name' => 'required|string|max:255',
        'newCampaign.description' => 'nullable|string',
        'newCampaign.platform' => 'required|string',
        'newCampaign.budget' => 'required|numeric|min:0',
        'newCampaign.start_date' => 'required|date',
        'newCampaign.end_date' => 'required|date|after:newCampaign.start_date',
        'newCampaign.status' => 'required|in:draft,active,paused,completed'
    ];

    public function mount(Team $team)
    {
        if (!Auth::user()->can('manage_campaigns', $team)) {
            abort(403);
        }

        $this->team = $team;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function createCampaign()
    {
        if (!Auth::user()->can('create_campaigns', $this->team)) {
            abort(403);
        }

        $this->validate();

        $campaign = $this->team->campaigns()->create([
            'name' => $this->newCampaign['name'],
            'description' => $this->newCampaign['description'],
            'platform' => $this->newCampaign['platform'],
            'budget' => $this->newCampaign['budget'],
            'start_date' => $this->newCampaign['start_date'],
            'end_date' => $this->newCampaign['end_date'],
            'status' => $this->newCampaign['status'],
            'created_by' => Auth::id()
        ]);

        $this->reset('newCampaign', 'showCreateForm');
        $this->dispatch('campaign-created', $campaign->id);
    }

    public function startEditing(Campaign $campaign)
    {
        if (!Auth::user()->can('manage_campaigns', $this->team)) {
            abort(403);
        }

        $this->editingCampaign = $campaign;
        $this->showEditForm = true;
    }

    public function updateCampaign()
    {
        if (!Auth::user()->can('manage_campaigns', $this->team)) {
            abort(403);
        }

        $this->validate([
            'editingCampaign.name' => 'required|string|max:255',
            'editingCampaign.description' => 'nullable|string',
            'editingCampaign.platform' => 'required|string',
            'editingCampaign.budget' => 'required|numeric|min:0',
            'editingCampaign.start_date' => 'required|date',
            'editingCampaign.end_date' => 'required|date|after:editingCampaign.start_date',
            'editingCampaign.status' => 'required|in:draft,active,paused,completed'
        ]);

        $this->editingCampaign->save();
        
        $this->reset('editingCampaign', 'showEditForm');
        $this->dispatch('campaign-updated');
    }

    public function deleteCampaign(Campaign $campaign)
    {
        if (!Auth::user()->can('delete_campaigns', $this->team)) {
            abort(403);
        }

        $campaign->delete();
        $this->dispatch('campaign-deleted');
    }

    public function render()
    {
        $campaigns = $this->team->campaigns()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%");
                });
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.team.campaigns', [
            'campaigns' => $campaigns,
            'platforms' => [
                'facebook' => 'Facebook',
                'instagram' => 'Instagram',
                'tiktok' => 'TikTok',
                'google' => 'Google Ads',
                'linkedin' => 'LinkedIn',
                'twitter' => 'Twitter',
            ],
            'statuses' => [
                'draft' => 'Draft',
                'active' => 'Active',
                'paused' => 'Paused',
                'completed' => 'Completed',
            ],
        ])->layout(\App\View\Components\AppLayout::class);
    }
}
