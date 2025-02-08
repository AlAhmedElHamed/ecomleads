<?php

namespace App\Livewire\Admin\AbTests;

use Livewire\Component;
use App\Models\AbTest;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;

class EditAbTest extends Component
{
    public AbTest $abTest;
    public $name;
    public $description;
    public $campaignId;
    public $startDate;
    public $endDate;
    public $confidenceLevel;
    public $minimumSampleSize;
    public $type;
    public $metrics = [];
    public $config = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'campaignId' => 'required|exists:campaigns,id',
        'startDate' => 'required|date',
        'endDate' => 'required|date|after:startDate',
        'confidenceLevel' => 'required|integer|min:80|max:99',
        'minimumSampleSize' => 'required|integer|min:100',
        'type' => 'required|string|in:variant,content,audience',
        'metrics' => 'required|array|min:1',
        'config' => 'required|array',
    ];

    public function mount(AbTest $abTest)
    {
        $this->abTest = $abTest;
        $this->name = $abTest->name;
        $this->description = $abTest->description;
        $this->campaignId = $abTest->campaign_id;
        $this->startDate = $abTest->start_date->format('Y-m-d');
        $this->endDate = $abTest->end_date->format('Y-m-d');
        $this->confidenceLevel = $abTest->confidence_level;
        $this->minimumSampleSize = $abTest->minimum_sample_size;
        $this->type = $abTest->type;
        $this->metrics = $abTest->metrics;
        $this->config = $abTest->config;
    }

    public function save()
    {
        $this->validate();

        $this->abTest->update([
            'name' => $this->name,
            'description' => $this->description,
            'campaign_id' => $this->campaignId,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'confidence_level' => $this->confidenceLevel,
            'minimum_sample_size' => $this->minimumSampleSize,
            'type' => $this->type,
            'metrics' => $this->metrics,
            'config' => $this->config,
        ]);

        session()->flash('success', 'A/B test updated successfully.');

        return redirect()->route('admin.ab-tests.show', $this->abTest);
    }

    public function render()
    {
        $campaigns = Campaign::where('team_id', Auth::user()->currentTeam->id)
            ->orderBy('name')
            ->get();

        return view('livewire.admin.ab-tests.edit-ab-test', [
            'campaigns' => $campaigns,
        ]);
    }
}
