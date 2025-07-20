<?php

namespace App\Livewire\Support;

use Livewire\Component;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Auth;

class ShowTicket extends Component
{
    public SupportTicket $ticket;
    public $newComment = '';
    public $editingTicket = false;
    public $title;
    public $description;
    public $priority;
    public $status;
    public $assignedTo;

    protected $rules = [
        'title' => 'required|min:5|max:255',
        'description' => 'required|min:10',
        'priority' => 'required|in:low,medium,high,urgent',
        'status' => 'required|in:open,in_progress,resolved,closed',
        'assignedTo' => 'nullable|exists:users,id',
    ];

    public function mount(SupportTicket $ticket)
    {
        $this->ticket = $ticket;
        $this->title = $ticket->title;
        $this->description = $ticket->description;
        $this->priority = $ticket->priority;
        $this->status = $ticket->status;
        $this->assignedTo = $ticket->assigned_to;
    }

    public function updateTicket()
    {
        $this->validate();

        $this->ticket->update([
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => $this->status,
            'assigned_to' => $this->assignedTo,
        ]);

        $this->editingTicket = false;
        session()->flash('message', 'Ticket updated successfully.');
    }

    public function addComment()
    {
        $this->validate([
            'newComment' => 'required|min:3',
        ]);

        $this->ticket->comments()->create([
            'content' => $this->newComment,
            'user_id' => Auth::id(),
        ]);

        $this->newComment = '';
        session()->flash('message', 'Comment added successfully.');
    }

    public function toggleStatus($status)
    {
        $this->ticket->update(['status' => $status]);
        session()->flash('message', 'Ticket status updated successfully.');
    }

    public function render()
    {
        return view('livewire.support.show-ticket', [
            'statuses' => [
                'open' => 'Open',
                'in_progress' => 'In Progress',
                'resolved' => 'Resolved',
                'closed' => 'Closed',
            ],
            'priorities' => [
                'low' => 'Low',
                'medium' => 'Medium',
                'high' => 'High',
                'urgent' => 'Urgent',
            ],
            'teamMembers' => Auth::user()->currentTeam->allUsers(),
        ]);
    }
}
