<?php

namespace App\Livewire\Team\Campaigns;

use App\Models\Campaign;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $name;
    public $description;
    public $status = 'active';

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'status' => 'required|in:active,inactive',
    ];

    public function save()
    {
        $this->validate();

        $campaign = Campaign::create([
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
            'team_id' => Auth::user()->currentTeam->id,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('team.campaigns.show', $campaign)
            ->with('flash.banner', 'Campaign created successfully.');
    }

    public function render()
    {
        return view('livewire.team.campaigns.create');
    }
}
