<?php

declare(strict_types=1);

namespace App\Livewire\Team;

use App\Models\BrandAsset;
use App\Models\BrandGuideline;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Rule;

class BrandAssets extends Component
{
    use WithPagination;
    use WithFileUploads;

    #[Rule('required|string|max:255')]
    public $title = '';

    #[Rule('nullable|string|max:1000')]
    public $description = '';

    #[Rule('required|file|max:10240|mimes:jpg,jpeg,png,gif,pdf,ai,psd,eps,svg')]
    public $assetFile;

    #[Rule('required|string|in:logo,icon,banner,document,other')]
    public $assetType = 'logo';

    #[Rule('array')]
    public $selectedPlatforms = [];

    #[Rule('array')]
    public $selectedCampaigns = [];

    #[Rule('nullable|exists:brand_guidelines,id')]
    public $guidelineId;

    public $showUploadModal = false;
    public $showDeleteModal = false;
    public $selectedAsset = null;
    public $search = '';
    public $filter = 'all';

    #[Title('Brand Asset Management')]
    public function mount()
    {
        $this->guidelineId = BrandGuideline::where('team_id', Auth::user()->currentTeam->id)
            ->first()?->id;
    }

    public function uploadAsset()
    {
        $this->validate();

        $path = $this->assetFile->store('brand-assets', 'public');

        $asset = BrandAsset::create([
            'team_id' => Auth::user()->currentTeam->id,
            'brand_guideline_id' => $this->guidelineId,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->assetType,
            'file_path' => $path,
            'file_name' => $this->assetFile->getClientOriginalName(),
            'file_size' => $this->assetFile->getSize(),
            'file_type' => $this->assetFile->getMimeType(),
            'social_media_platforms' => $this->selectedPlatforms,
        ]);

        // Link asset to selected campaigns
        foreach ($this->selectedCampaigns as $campaignId) {
            foreach ($this->selectedPlatforms as $platform) {
                $asset->campaigns()->attach($campaignId, [
                    'platform' => $platform,
                    'status' => 'active'
                ]);
            }
        }

        $this->reset(['title', 'description', 'assetFile', 'assetType', 'selectedPlatforms', 'selectedCampaigns', 'showUploadModal']);
        $this->dispatch('asset-uploaded');
    }

    public function confirmDelete(BrandAsset $asset)
    {
        $this->selectedAsset = $asset;
        $this->showDeleteModal = true;
    }

    public function deleteAsset()
    {
        if ($this->selectedAsset) {
            Storage::disk('public')->delete($this->selectedAsset->file_path);
            $this->selectedAsset->delete();
        }

        $this->reset(['selectedAsset', 'showDeleteModal']);
        $this->dispatch('asset-deleted');
    }

    public function downloadAsset(BrandAsset $asset)
    {
        return Storage::disk('public')->download(
            $asset->file_path,
            $asset->file_name
        );
    }

    public function render()
    {
        $query = BrandAsset::where('team_id', Auth::user()->currentTeam->id)
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filter !== 'all', function ($query) {
                $query->where('type', $this->filter);
            })
            ->with(['campaigns' => function ($query) {
                $query->select('campaigns.id', 'campaigns.name', 'platform', 'status');
            }])
            ->latest();

        return view('livewire.team.brand-assets', [
            'assets' => $query->paginate(12),
            'guidelines' => BrandGuideline::where('team_id', Auth::user()->currentTeam->id)->get(),
            'campaigns' => Campaign::where('team_id', Auth::user()->currentTeam->id)
                ->select('id', 'name')
                ->orderBy('name')
                ->get(),
            'assetTypes' => [
                'logo' => 'Logos & Marks',
                'icon' => 'Icons & Symbols',
                'banner' => 'Banners & Headers',
                'document' => 'Brand Documents',
                'other' => 'Other Assets',
            ],
            'platforms' => [
                'facebook' => 'Facebook',
                'instagram' => 'Instagram',
                'tiktok' => 'TikTok',
                'linkedin' => 'LinkedIn',
                'twitter' => 'Twitter',
            ],
        ])->layout('layouts.app');
    }
}
