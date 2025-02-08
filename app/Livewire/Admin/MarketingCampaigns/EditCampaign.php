<?php

namespace App\Livewire\Admin\MarketingCampaigns;

use App\Models\Campaign;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditCampaign extends Component
{
    use WithFileUploads;

    public Campaign $campaign;
    public $name;
    public $description;
    public $status;
    public $startDate;
    public $endDate;
    public $budget;
    public $targetAudience;
    public $successMetrics;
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

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
        $this->name = $campaign->name;
        $this->description = $campaign->description;
        $this->status = $campaign->status;
        $this->startDate = $campaign->start_date->format('Y-m-d');
        $this->endDate = $campaign->end_date->format('Y-m-d');
        $this->budget = $campaign->budget;
        $this->targetAudience = $campaign->target_audience;
        $this->successMetrics = $campaign->success_metrics;
    }

    public function save()
    {
        $this->validate();

        $this->campaign->update([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'status' => $this->status,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'budget' => $this->budget,
            'target_audience' => $this->targetAudience,
            'success_metrics' => $this->successMetrics
        ]);

        foreach ($this->assets as $asset) {
            $path = $asset->store('campaign-assets', 'public');
            $this->campaign->assets()->create([
                'name' => $asset->getClientOriginalName(),
                'path' => $path,
                'type' => $asset->getMimeType()
            ]);
        }

        session()->flash('success', 'Campaign updated successfully.');
        return redirect()->route('admin.marketing-campaigns.show', $this->campaign);
    }

    public function render()
    {
        return view('livewire.admin.marketing-campaigns.edit-campaign');
    }
}
