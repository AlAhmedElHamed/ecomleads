<?php

namespace App\Livewire\Admin\MarketingCampaigns;

use App\Models\Campaign;
use Livewire\Component;

class ShowCampaign extends Component
{
    public Campaign $campaign;

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
    }

    public function updateStatus($status)
    {
        $this->campaign->update(['status' => $status]);
        session()->flash('success', 'Campaign status updated successfully.');
    }

    public function deleteAsset($assetId)
    {
        $asset = $this->campaign->assets()->findOrFail($assetId);
        $asset->delete();
        session()->flash('success', 'Asset deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.marketing-campaigns.show-campaign');
    }
}
