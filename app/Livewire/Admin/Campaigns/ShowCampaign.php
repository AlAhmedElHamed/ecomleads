<?php

namespace App\Livewire\Admin\Campaigns;

use Livewire\Component;
use App\Models\Campaign;

class ShowCampaign extends Component
{
    public Campaign $campaign;

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
    }

    public function render()
    {
        return view('livewire.admin.campaigns.show-campaign');
    }
}
