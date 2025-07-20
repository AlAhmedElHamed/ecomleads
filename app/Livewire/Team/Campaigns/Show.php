<?php

namespace App\Livewire\Team\Campaigns;

use App\Models\Campaign;
use Livewire\Component;

class Show extends Component
{
    public Campaign $campaign;

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
    }

    public function render()
    {
        return view('livewire.team.campaigns.show');
    }
}
