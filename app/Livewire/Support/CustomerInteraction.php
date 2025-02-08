<?php

namespace App\Livewire\Support;

use App\Models\Team;
use App\Models\User;
use App\Models\Interaction;
use App\Models\InteractionNote;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class CustomerInteraction extends Component
{
    use WithPagination, WithFileUploads;

    public Team $team;
    public ?Interaction $editingInteraction = null;
    public ?InteractionNote $newNote = null;
    public $attachments = [];
    public array $filters = [
        'type' => '',
        'status' => '',
        'assigned_to' => '',
        'search' => '',
    ];

    protected $rules = [
        'editingInteraction.customer_id' => 'required|exists:users,id',
        'editingInteraction.type' => 'required|in:call,email,chat,meeting,other',
        'editingInteraction.status' => 'required|in:pending,in_progress,completed,follow_up',
        'editingInteraction.subject' => 'required|string|max:255',
        'editingInteraction.description' => 'required|string',
        'editingInteraction.assigned_to' => 'nullable|exists:users,id',
        'editingInteraction.scheduled_at' => 'nullable|date',
        'editingInteraction.completed_at' => 'nullable|date',
        'editingInteraction.metadata' => 'nullable|array',
        'newNote.content' => 'required|string',
        'attachments.*' => 'nullable|file|max:10240',
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function createInteraction()
    {
        $this->editingInteraction = new Interaction();
        $this->editingInteraction->team_id = $this->team->id;
        $this->editingInteraction->status = 'pending';
        $this->editingInteraction->metadata = [];
        $this->attachments = [];
        $this->dispatch('open-modal', 'interaction-form');
    }

    public function editInteraction(Interaction $interaction)
    {
        $this->editingInteraction = $interaction;
        $this->attachments = [];
        $this->dispatch('open-modal', 'interaction-form');
    }

    public function saveInteraction()
    {
        $this->validate();

        if (!$this->editingInteraction->exists) {
            $this->editingInteraction->created_by = auth()->id();
        }

        $this->editingInteraction->team_id = $this->team->id;
        $this->editingInteraction->save();

        foreach ($this->attachments as $attachment) {
            $path = $attachment->store('interaction-attachments', 'public');
            $this->editingInteraction->attachments()->create([
                'path' => $path,
                'name' => $attachment->getClientOriginalName(),
                'mime_type' => $attachment->getMimeType(),
                'size' => $attachment->getSize(),
            ]);
        }

        $this->dispatch('close-modal', 'interaction-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Interaction saved successfully'),
        ]);
    }

    public function addNote(Interaction $interaction)
    {
        $this->editingInteraction = $interaction;
        $this->newNote = new InteractionNote();
        $this->attachments = [];
        $this->dispatch('open-modal', 'note-form');
    }

    public function saveNote()
    {
        $this->validate([
            'newNote.content' => 'required|string',
            'attachments.*' => 'nullable|file|max:10240',
        ]);

        $this->newNote->interaction_id = $this->editingInteraction->id;
        $this->newNote->user_id = auth()->id();
        $this->newNote->save();

        foreach ($this->attachments as $attachment) {
            $path = $attachment->store('interaction-attachments', 'public');
            $this->newNote->attachments()->create([
                'path' => $path,
                'name' => $attachment->getClientOriginalName(),
                'mime_type' => $attachment->getMimeType(),
                'size' => $attachment->getSize(),
            ]);
        }

        $this->dispatch('close-modal', 'note-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Note added successfully'),
        ]);
    }

    public function assignInteraction(Interaction $interaction, $userId)
    {
        $interaction->assigned_to = $userId;
        $interaction->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Interaction assigned successfully'),
        ]);
    }

    public function updateStatus(Interaction $interaction, $status)
    {
        $interaction->status = $status;
        if ($status === 'completed') {
            $interaction->completed_at = now();
        }
        $interaction->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Interaction status updated successfully'),
        ]);
    }

    public function render()
    {
        $interactions = Interaction::query()
            ->where('team_id', $this->team->id)
            ->when($this->filters['type'], fn($query, $type) => 
                $query->where('type', $type)
            )
            ->when($this->filters['status'], fn($query, $status) => 
                $query->where('status', $status)
            )
            ->when($this->filters['assigned_to'], fn($query, $userId) => 
                $query->where('assigned_to', $userId)
            )
            ->when($this->filters['search'], fn($query, $search) => 
                $query->where(fn($query) =>
                    $query->where('subject', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                )
            )
            ->with(['customer', 'assignee', 'creator', 'notes.user', 'attachments'])
            ->orderBy('scheduled_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $supportTeam = User::whereHas('roles', fn($query) => 
            $query->where('name', 'support')
        )->get();

        $customers = User::whereHas('roles', fn($query) => 
            $query->where('name', 'customer')
        )->get();

        $metrics = [
            'total_pending' => Interaction::where('team_id', $this->team->id)
                ->where('status', 'pending')
                ->count(),
            'total_in_progress' => Interaction::where('team_id', $this->team->id)
                ->where('status', 'in_progress')
                ->count(),
            'completed_today' => Interaction::where('team_id', $this->team->id)
                ->where('status', 'completed')
                ->whereDate('completed_at', today())
                ->count(),
            'follow_ups' => Interaction::where('team_id', $this->team->id)
                ->where('status', 'follow_up')
                ->count(),
        ];

        return view('livewire.support.customer-interaction', [
            'interactions' => $interactions,
            'supportTeam' => $supportTeam,
            'customers' => $customers,
            'metrics' => $metrics,
        ]);
    }
}
