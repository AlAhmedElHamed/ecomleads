<?php

namespace App\Livewire\Team\Campaigns;

use Livewire\Component;
use App\Models\Campaign;

class ShowCampaign extends Component
{
    public Campaign $campaign;

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
        
        if ($campaign->team_id !== auth()->user()->currentTeam->id) {
            abort(403);
        }
    }

    public function render()
    {
        return view('livewire.team.campaigns.show');
    }
}
