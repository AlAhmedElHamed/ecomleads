<?php

namespace App\Livewire\Team\Campaigns;

use App\Models\Campaign;
use Livewire\Component;

class Edit extends Component
{
    public Campaign $campaign;
    public $name;
    public $description;
    public $status;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'status' => 'required|in:active,inactive',
    ];

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
        $this->name = $campaign->name;
        $this->description = $campaign->description;
        $this->status = $campaign->status;
    }

    public function save()
    {
        $this->validate();

        $this->campaign->update([
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
        ]);

        return redirect()->route('team.campaigns.show', $this->campaign)
            ->with('flash.banner', 'Campaign updated successfully.');
    }

    public function render()
    {
        return view('livewire.team.campaigns.edit');
    }
}
