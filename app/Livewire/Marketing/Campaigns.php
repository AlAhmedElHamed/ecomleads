<?php

namespace App\Livewire\Marketing;

use Livewire\Component;
use App\Models\Campaign;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Campaigns extends Component
{
    use WithPagination;

    public $search = '';
    public $platform = '';
    public $status = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $showFilters = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'platform' => ['except' => ''],
        'status' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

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

    public function toggleFilters()
    {
        $this->showFilters = !$this->showFilters;
    }

    public function resetFilters()
    {
        $this->reset(['search', 'platform', 'status', 'sortField', 'sortDirection']);
    }

    public function getCampaigns()
    {
        return Campaign::query()
            ->where('team_id', Auth::user()->currentTeam->id)
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->platform, fn ($query) => $query->where('platform', $this->platform))
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.marketing.campaigns', [
            'campaigns' => $this->getCampaigns(),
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
        ]);
    }
}
