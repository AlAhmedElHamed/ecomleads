<?php

namespace App\Livewire\Marketing;

use App\Models\Team;
use App\Models\Creative;
use App\Models\CreativeTemplate;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreativeManager extends Component
{
    use WithPagination, WithFileUploads;

    public Team $team;
    public ?Creative $editingCreative = null;
    public $uploadedFile = null;
    public array $filters = [
        'type' => '',
        'status' => '',
        'campaign_id' => '',
        'template_id' => '',
        'search' => '',
    ];

    protected $rules = [
        'editingCreative.name' => 'required|string|max:255',
        'editingCreative.type' => 'required|in:image,video,carousel',
        'editingCreative.status' => 'required|in:draft,active,archived',
        'editingCreative.campaign_id' => 'nullable|exists:campaigns,id',
        'editingCreative.template_id' => 'nullable|exists:creative_templates,id',
        'editingCreative.content' => 'required|array',
        'editingCreative.metadata' => 'nullable|array',
        'uploadedFile' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,gif,mp4,mov',
    ];

    public function mount(Team $team)
    {
        if (!auth()->user()->can('manage_creatives', $team)) {
            abort(403);
        }
        $this->team = $team;
    }

    public function createCreative()
    {
        if (!auth()->user()->can('manage_creatives', $this->team)) {
            abort(403);
        }
        $this->editingCreative = new Creative();
        $this->editingCreative->team_id = $this->team->id;
        $this->editingCreative->content = [];
        $this->editingCreative->metadata = [];
        $this->uploadedFile = null;
        $this->dispatch('open-modal', 'creative-form');
    }

    public function editCreative(Creative $creative)
    {
        $this->editingCreative = $creative;
        $this->uploadedFile = null;
        $this->dispatch('open-modal', 'creative-form');
    }

    public function saveCreative()
    {
        $this->validate();

        if ($this->uploadedFile) {
            $path = $this->uploadedFile->store('creatives', 'public');
            $this->editingCreative->content['file'] = $path;
            $this->editingCreative->content['type'] = $this->uploadedFile->getMimeType();
            $this->editingCreative->content['size'] = $this->uploadedFile->getSize();
        }

        if (!isset($this->editingCreative->metadata['dimensions'])) {
            $this->editingCreative->metadata['dimensions'] = [
                'width' => 1200,
                'height' => 628
            ];
        }

        $this->editingCreative->save();

        $this->dispatch('close-modal', 'creative-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Creative saved successfully'),
        ]);
    }

    public function duplicateCreative(Creative $creative)
    {
        $newCreative = $creative->replicate();
        $newCreative->name = $creative->name . ' (Copy)';
        $newCreative->status = 'draft';
        
        if (isset($creative->content['file'])) {
            $originalPath = $creative->content['file'];
            $newPath = 'creatives/' . Str::random(40) . '.' . pathinfo($originalPath, PATHINFO_EXTENSION);
            Storage::disk('public')->copy($originalPath, $newPath);
            $newCreative->content['file'] = $newPath;
        }
        
        $newCreative->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Creative duplicated successfully'),
        ]);
    }

    public function archiveCreative(Creative $creative)
    {
        $creative->status = 'archived';
        $creative->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Creative archived successfully'),
        ]);
    }

    public function render()
    {
        $creatives = Creative::query()
            ->where('team_id', $this->team->id)
            ->when($this->filters['type'], fn($query, $type) => 
                $query->where('type', $type)
            )
            ->when($this->filters['status'], fn($query, $status) => 
                $query->where('status', $status)
            )
            ->when($this->filters['campaign_id'], fn($query, $campaignId) => 
                $query->where('campaign_id', $campaignId)
            )
            ->when($this->filters['template_id'], fn($query, $templateId) => 
                $query->where('template_id', $templateId)
            )
            ->when($this->filters['search'], fn($query, $search) => 
                $query->where('name', 'like', "%{$search}%")
            )
            ->with(['campaign', 'template'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $campaigns = Campaign::where('team_id', $this->team->id)
            ->where('status', '!=', 'completed')
            ->select('id', 'name')
            ->get();

        $templates = CreativeTemplate::where('team_id', $this->team->id)
            ->orWhere('is_global', true)
            ->select('id', 'name')
            ->get();

        $metrics = [
            'total_creatives' => Creative::where('team_id', $this->team->id)->count(),
            'active_creatives' => Creative::where('team_id', $this->team->id)
                ->where('status', 'active')
                ->count(),
            'draft_creatives' => Creative::where('team_id', $this->team->id)
                ->where('status', 'draft')
                ->count(),
        ];

        return view('livewire.marketing.creative-manager', [
            'creatives' => $creatives,
            'campaigns' => $campaigns,
            'templates' => $templates,
            'metrics' => $metrics,
        ]);
    }
}
