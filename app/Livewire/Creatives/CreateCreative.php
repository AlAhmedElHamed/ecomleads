<?php

namespace App\Livewire\Creatives;

use App\Models\AdSet;
use App\Models\Creative;
use App\Services\Facebook\FacebookService;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateCreative extends Component
{
    use WithFileUploads;

    public AdSet $adSet;
    public $name = '';
    public $type = 'image';
    public $headline = '';
    public $description = '';
    public $callToAction = '';
    public $mediaFile;
    public $destinationUrl = '';
    public $trackingUrl = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'type' => 'required|in:image,video,carousel',
        'headline' => 'required|string|max:255',
        'description' => 'required|string',
        'callToAction' => 'required|string',
        'mediaFile' => 'required|file|max:10240', // 10MB max
        'destinationUrl' => 'required|url',
        'trackingUrl' => 'nullable|url',
    ];

    public function mount(AdSet $adSet)
    {
        $this->adSet = $adSet;
    }

    public function save()
    {
        $this->validate();

        // Store the media file
        $mediaPath = $this->mediaFile->store('creatives', 'public');

        try {
            // Create creative on Facebook
            $facebookService = app(FacebookService::class);
            $facebookService->setAccount($this->adSet->campaign->user->socialAccounts()->where('provider', 'facebook')->first());

            $response = $facebookService->createCreative([
                'ad_account_id' => $this->adSet->campaign->ad_account_id,
                'page_id' => $this->adSet->campaign->page_id,
                'name' => $this->name,
                'media_file' => storage_path('app/public/' . $mediaPath),
                'headline' => $this->headline,
                'description' => $this->description,
                'call_to_action' => $this->callToAction,
                'destination_url' => $this->destinationUrl,
            ]);

            // Create local creative record
            Creative::create([
                'user_id' => auth()->id(),
                'ad_set_id' => $this->adSet->id,
                'platform_creative_id' => $response['id'],
                'name' => $this->name,
                'type' => $this->type,
                'status' => 'active',
                'headline' => $this->headline,
                'description' => $this->description,
                'call_to_action' => $this->callToAction,
                'media_url' => $mediaPath,
                'destination_url' => $this->destinationUrl,
                'tracking_url' => $this->trackingUrl,
                'metadata' => [
                    'effective_object_story_id' => $response['effective_object_story_id']
                ]
            ]);

            session()->flash('success', 'Creative created successfully.');
            return redirect()->route('campaigns.ad-sets.show', [$this->adSet->campaign, $this->adSet]);
        } catch (\Exception $e) {
            report($e);
            session()->flash('error', 'Failed to create creative. Please try again.');
        }
    }

    public function render()
    {
        return view('livewire.creatives.create-creative');
    }
}
