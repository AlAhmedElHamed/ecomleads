<?php

namespace App\Livewire\Team\Campaigns;

use Livewire\Component;
use App\Models\Campaign;

class EditCampaign extends Component
{
    public Campaign $campaign;
    public $name;
    public $description;
    public $budget;
    public $startDate;
    public $endDate;
    public $status;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'budget' => 'required|numeric|min:0',
        'startDate' => 'required|date',
        'endDate' => 'required|date|after:startDate',
        'status' => 'required|in:draft,active,paused,completed',
    ];

    public function mount(Campaign $campaign)
    {
        if ($campaign->team_id !== auth()->user()->currentTeam->id) {
            abort(403);
        }

        $this->campaign = $campaign;
        $this->name = $campaign->name;
        $this->description = $campaign->description;
        $this->budget = $campaign->budget;
        $this->startDate = $campaign->start_date->format('Y-m-d');
        $this->endDate = $campaign->end_date->format('Y-m-d');
        $this->status = $campaign->status;
    }

    public function save()
    {
        $this->validate();

        $this->campaign->update([
            'name' => $this->name,
            'description' => $this->description,
            'budget' => $this->budget,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'status' => $this->status,
        ]);

        return redirect()->route('team.campaigns.show', $this->campaign)
            ->with('success', 'Campaign updated successfully.');
    }

    public function render()
    {
        return view('livewire.team.campaigns.edit');
    }
}
