<?php

namespace App\Livewire\Assets;

use App\Models\Asset;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class ManageAssets extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $name = '';
    public $description = '';
    public $file;
    public $type = 'image';
    public $tags = [];
    public $search = '';
    public $selectedType = '';
    
    public $isCreating = false;
    public $editingAsset = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedType' => ['except' => ''],
    ];

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'file' => 'required|file|max:10240', // 10MB max
        'type' => 'required|string|in:image,video,document,other',
        'tags' => 'nullable|array',
        'tags.*' => 'string|max:50'
    ];

    public function toggleCreateModal()
    {
        $this->isCreating = !$this->isCreating;
        $this->reset(['name', 'description', 'file', 'type', 'tags']);
    }

    public function editAsset(Asset $asset)
    {
        $this->editingAsset = $asset;
        $this->name = $asset->name;
        $this->description = $asset->description;
        $this->type = $asset->type;
        $this->tags = $asset->tags;
    }

    public function cancelEdit()
    {
        $this->editingAsset = null;
        $this->reset(['name', 'description', 'type', 'tags']);
    }

    public function save()
    {
        $this->validate();

        $path = $this->file->store('assets', 'public');

        Asset::create([
            'team_id' => auth()->user()->currentTeam->id,
            'name' => $this->name,
            'description' => $this->description,
            'file_path' => $path,
            'file_name' => $this->file->getClientOriginalName(),
            'file_size' => $this->file->getSize(),
            'mime_type' => $this->file->getMimeType(),
            'type' => $this->type,
            'tags' => $this->tags,
            'uploaded_by' => auth()->id()
        ]);

        $this->reset();
        $this->isCreating = false;
        $this->dispatch('asset-created');
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|in:image,video,document,other',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50'
        ]);

        $this->editingAsset->update([
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type,
            'tags' => $this->tags,
        ]);

        $this->cancelEdit();
        $this->dispatch('asset-updated');
    }

    public function delete(Asset $asset)
    {
        if (Storage::disk('public')->exists($asset->file_path)) {
            Storage::disk('public')->delete($asset->file_path);
        }

        $asset->delete();
        $this->dispatch('asset-deleted');
    }

    public function render()
    {
        $assets = Asset::query()
            ->where('team_id', auth()->user()->currentTeam->id)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%')
                        ->orWhereJsonContains('tags', $this->search);
                });
            })
            ->when($this->selectedType, function ($query) {
                $query->where('type', $this->selectedType);
            })
            ->latest()
            ->paginate(12);

        return view('livewire.assets.manage-assets', [
            'assets' => $assets
        ]);
    }
}
