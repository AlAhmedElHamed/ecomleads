<?php

namespace App\Livewire\Admin\AbTests;

use Livewire\Component;
use App\Models\AbTest;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;

class CreateAbTest extends Component
{
    public $name = '';
    public $description = '';
    public $campaignId;
    public $startDate;
    public $endDate;
    public $confidenceLevel = 95;
    public $minimumSampleSize = 1000;
    public $type = 'variant';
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

    public function mount()
    {
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->addDays(30)->format('Y-m-d');
    }

    public function save()
    {
        $this->validate();

        $abTest = AbTest::create([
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
            'status' => AbTest::STATUS_DRAFT,
            'team_id' => Auth::user()->currentTeam->id,
            'user_id' => Auth::id(),
        ]);

        session()->flash('success', 'A/B test created successfully.');

        return redirect()->route('admin.ab-tests.show', $abTest);
    }

    public function render()
    {
        $campaigns = Campaign::where('team_id', Auth::user()->currentTeam->id)
            ->orderBy('name')
            ->get();

        return view('livewire.admin.ab-tests.create-ab-test', [
            'campaigns' => $campaigns,
        ]);
    }
}
