<?php

namespace App\Livewire\Admin\Campaigns;

use Livewire\Component;
use App\Models\Campaign;

class EditCampaign extends Component
{
    public Campaign $campaign;

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
    }

    public function render()
    {
        return view('livewire.admin.campaigns.edit-campaign');
    }
}
