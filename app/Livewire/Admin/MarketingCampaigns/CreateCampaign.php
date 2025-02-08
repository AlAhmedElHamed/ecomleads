<?php

namespace App\Livewire\Admin\MarketingCampaigns;

use App\Models\Campaign;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateCampaign extends Component
{
    use WithFileUploads;

    public $name = '';
    public $description = '';
    public $status = 'draft';
    public $startDate;
    public $endDate;
    public $budget;
    public $targetAudience = '';
    public $successMetrics = '';
    public $assets = [];

    protected $rules = [
        'name' => 'required|min:3|max:255',
        'description' => 'required',
        'status' => 'required|in:draft,active,paused,completed',
        'startDate' => 'required|date',
        'endDate' => 'required|date|after:startDate',
        'budget' => 'required|numeric|min:0',
        'targetAudience' => 'required',
        'successMetrics' => 'required',
        'assets.*' => 'nullable|file|max:10240'
    ];

    public function mount()
    {
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->addMonths(1)->format('Y-m-d');
    }

    public function save()
    {
        $this->validate();

        $campaign = Campaign::create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'status' => $this->status,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'budget' => $this->budget,
            'target_audience' => $this->targetAudience,
            'success_metrics' => $this->successMetrics,
            'team_id' => auth()->user()->currentTeam->id,
            'created_by' => auth()->id()
        ]);

        foreach ($this->assets as $asset) {
            $path = $asset->store('campaign-assets', 'public');
            $campaign->assets()->create([
                'name' => $asset->getClientOriginalName(),
                'path' => $path,
                'type' => $asset->getMimeType()
            ]);
        }

        session()->flash('success', 'Campaign created successfully.');
        return redirect()->route('admin.marketing-campaigns.show', $campaign);
    }

    public function render()
    {
        return view('livewire.admin.marketing-campaigns.create-campaign');
    }
}
