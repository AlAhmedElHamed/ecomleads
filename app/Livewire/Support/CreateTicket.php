<?php

namespace App\Livewire\Support;

use Livewire\Component;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateTicket extends Component
{
    public $title = '';
    public $description = '';
    public $priority = 'medium';
    public $category = '';
    public $showModal = false;

    protected $rules = [
        'title' => 'required|min:5|max:255',
        'description' => 'required|min:10',
        'priority' => 'required|in:low,medium,high,urgent',
        'category' => 'required|string',
    ];

    public function createTicket()
    {
        $this->validate();

        $ticket = SupportTicket::create([
            'ticket_id' => 'TKT-' . strtoupper(Str::random(8)),
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'category' => $this->category,
            'status' => 'open',
            'team_id' => Auth::user()->currentTeam->id,
            'created_by' => Auth::id(),
        ]);

        $this->reset();
        $this->showModal = false;

        session()->flash('message', 'Ticket created successfully.');

        return redirect()->route('support.tickets.show', $ticket);
    }

    public function render()
    {
        return view('livewire.support.create-ticket', [
            'categories' => [
                'general' => 'General Support',
                'technical' => 'Technical Issue',
                'billing' => 'Billing Question',
                'feature' => 'Feature Request',
                'bug' => 'Bug Report',
            ],
        ]);
    }
}
