<?php

namespace App\Livewire\Support;

use App\Models\Team;
use App\Models\User;
use App\Models\Ticket;
use App\Models\TicketReply;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketManager extends Component
{
    use WithPagination, WithFileUploads;

    public Team $team;
    public ?Ticket $editingTicket = null;
    public ?TicketReply $newReply = null;
    public $attachments = [];
    public array $filters = [
        'status' => '',
        'priority' => '',
        'category' => '',
        'assigned_to' => '',
        'search' => '',
    ];

    protected $rules = [
        'editingTicket.subject' => 'required|string|max:255',
        'editingTicket.description' => 'required|string',
        'editingTicket.status' => 'required|in:open,in_progress,waiting_customer,resolved,closed',
        'editingTicket.priority' => 'required|in:low,medium,high,urgent',
        'editingTicket.category' => 'required|string',
        'editingTicket.assigned_to' => 'nullable|exists:users,id',
        'editingTicket.due_date' => 'nullable|date',
        'editingTicket.metadata' => 'nullable|array',
        'newReply.content' => 'required|string',
        'attachments.*' => 'nullable|file|max:10240',
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function createTicket()
    {
        $this->editingTicket = new Ticket();
        $this->editingTicket->team_id = $this->team->id;
        $this->editingTicket->status = 'open';
        $this->editingTicket->priority = 'medium';
        $this->editingTicket->metadata = [];
        $this->attachments = [];
        $this->dispatch('open-modal', 'ticket-form');
    }

    public function editTicket(Ticket $ticket)
    {
        $this->editingTicket = $ticket;
        $this->attachments = [];
        $this->dispatch('open-modal', 'ticket-form');
    }

    public function saveTicket()
    {
        $this->validate();

        if (!$this->editingTicket->exists) {
            $this->editingTicket->created_by = auth()->id();
        }

        $this->editingTicket->team_id = $this->team->id;
        $this->editingTicket->save();

        foreach ($this->attachments as $attachment) {
            $path = $attachment->store('ticket-attachments', 'public');
            $this->editingTicket->attachments()->create([
                'path' => $path,
                'name' => $attachment->getClientOriginalName(),
                'mime_type' => $attachment->getMimeType(),
                'size' => $attachment->getSize(),
            ]);
        }

        $this->dispatch('close-modal', 'ticket-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Ticket saved successfully'),
        ]);
    }

    public function addReply(Ticket $ticket)
    {
        $this->editingTicket = $ticket;
        $this->newReply = new TicketReply();
        $this->attachments = [];
        $this->dispatch('open-modal', 'reply-form');
    }

    public function saveReply()
    {
        $this->validate([
            'newReply.content' => 'required|string',
            'attachments.*' => 'nullable|file|max:10240',
        ]);

        $this->newReply->ticket_id = $this->editingTicket->id;
        $this->newReply->user_id = auth()->id();
        $this->newReply->save();

        foreach ($this->attachments as $attachment) {
            $path = $attachment->store('ticket-attachments', 'public');
            $this->newReply->attachments()->create([
                'path' => $path,
                'name' => $attachment->getClientOriginalName(),
                'mime_type' => $attachment->getMimeType(),
                'size' => $attachment->getSize(),
            ]);
        }

        // Update ticket status if needed
        if ($this->editingTicket->status === 'waiting_customer' && auth()->id() === $this->editingTicket->created_by) {
            $this->editingTicket->status = 'open';
            $this->editingTicket->save();
        } elseif (auth()->id() !== $this->editingTicket->created_by) {
            $this->editingTicket->status = 'waiting_customer';
            $this->editingTicket->save();
        }

        $this->dispatch('close-modal', 'reply-form');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Reply added successfully'),
        ]);
    }

    public function assignTicket(Ticket $ticket, $userId)
    {
        $ticket->assigned_to = $userId;
        $ticket->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Ticket assigned successfully'),
        ]);
    }

    public function updateStatus(Ticket $ticket, $status)
    {
        $ticket->status = $status;
        $ticket->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Ticket status updated successfully'),
        ]);
    }

    public function updatePriority(Ticket $ticket, $priority)
    {
        $ticket->priority = $priority;
        $ticket->save();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Ticket priority updated successfully'),
        ]);
    }

    public function render()
    {
        $tickets = Ticket::query()
            ->where('team_id', $this->team->id)
            ->when($this->filters['status'], fn($query, $status) => 
                $query->where('status', $status)
            )
            ->when($this->filters['priority'], fn($query, $priority) => 
                $query->where('priority', $priority)
            )
            ->when($this->filters['category'], fn($query, $category) => 
                $query->where('category', $category)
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
            ->with(['creator', 'assignee', 'replies.user', 'attachments'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $supportTeam = User::whereHas('roles', fn($query) => 
            $query->where('name', 'support')
        )->get();

        $metrics = [
            'total_open' => Ticket::where('team_id', $this->team->id)
                ->whereIn('status', ['open', 'in_progress'])
                ->count(),
            'waiting_customer' => Ticket::where('team_id', $this->team->id)
                ->where('status', 'waiting_customer')
                ->count(),
            'resolved_today' => Ticket::where('team_id', $this->team->id)
                ->whereIn('status', ['resolved', 'closed'])
                ->whereDate('updated_at', today())
                ->count(),
            'urgent_tickets' => Ticket::where('team_id', $this->team->id)
                ->where('priority', 'urgent')
                ->whereNotIn('status', ['resolved', 'closed'])
                ->count(),
        ];

        $categories = Ticket::where('team_id', $this->team->id)
            ->distinct()
            ->pluck('category');

        return view('livewire.support.ticket-manager', [
            'tickets' => $tickets,
            'supportTeam' => $supportTeam,
            'metrics' => $metrics,
            'categories' => $categories,
        ]);
    }
}
