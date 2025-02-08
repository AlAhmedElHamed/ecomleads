<?php

namespace App\Livewire\Campaigns;

use App\Models\Campaign;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class ManageCampaigns extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $platform = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $campaigns = Campaign::query()
            ->with(['adAccount.socialAccount'])
            ->whereHas('user', fn($q) => $q->where('id', auth()->id()))
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->status !== '', fn($q) => $q->where('status', $this->status))
            ->when($this->platform, function($q) {
                $q->whereHas('adAccount.socialAccount', fn($q) => $q->where('platform', $this->platform));
            })
            ->latest()
            ->paginate(10);

        return view('livewire.campaigns.manage-campaigns', [
            'campaigns' => $campaigns
        ]);
    }

    public function toggleStatus(Campaign $campaign)
    {
        $campaign->update(['status' => !$campaign->status]);
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Campaign status updated successfully'
        ]);
    }
}
