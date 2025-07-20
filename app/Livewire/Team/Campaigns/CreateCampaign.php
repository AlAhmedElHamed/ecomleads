<?php

namespace App\Livewire\Team\Campaigns;

use Livewire\Component;
use App\Models\Campaign;

class CreateCampaign extends Component
{
    public $name = '';
    public $description = '';
    public $budget = 0;
    public $startDate;
    public $endDate;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'budget' => 'required|numeric|min:0',
        'startDate' => 'required|date',
        'endDate' => 'required|date|after:startDate',
    ];

    public function mount()
    {
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->addDays(30)->format('Y-m-d');
    }

    public function save()
    {
        $this->validate();

        $campaign = Campaign::create([
            'name' => $this->name,
            'description' => $this->description,
            'budget' => $this->budget,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'status' => 'draft',
            'team_id' => auth()->user()->currentTeam->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('team.campaigns.show', $campaign)
            ->with('success', 'Campaign created successfully.');
    }

    public function render()
    {
        return view('livewire.team.campaigns.create');
    }
}
