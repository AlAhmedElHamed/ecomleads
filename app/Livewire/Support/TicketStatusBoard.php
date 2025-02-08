<?php

namespace App\Livewire\Support;

use App\Models\Team;
use App\Models\Ticket;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class TicketStatusBoard extends Component
{
    use WithPagination;

    public Team $team;
    public array $filters = [
        'priority' => '',
        'category' => '',
        'assigned_to' => ''
    ];

    protected $queryString = [
        'filters' => ['except' => [
            'priority' => '',
            'category' => '',
            'assigned_to' => ''
        ]]
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function getStatusColumnsProperty()
    {
        return [
            'open' => [
                'title' => __('Open'),
                'color' => 'blue',
                'icon' => 'inbox'
            ],
            'in_progress' => [
                'title' => __('In Progress'),
                'color' => 'yellow',
                'icon' => 'arrow-path'
            ],
            'waiting_customer' => [
                'title' => __('Waiting Customer'),
                'color' => 'purple',
                'icon' => 'clock'
            ],
            'resolved' => [
                'title' => __('Resolved'),
                'color' => 'green',
                'icon' => 'check-circle'
            ]
        ];
    }

    public function getTicketsByStatusProperty()
    {
        $query = Ticket::query()
            ->where('team_id', $this->team->id)
            ->with(['assignee', 'creator'])
            ->when($this->filters['priority'], fn($q) => 
                $q->where('priority', $this->filters['priority'])
            )
            ->when($this->filters['category'], fn($q) => 
                $q->where('category', $this->filters['category'])
            )
            ->when($this->filters['assigned_to'], fn($q) => 
                $q->where('assigned_to', $this->filters['assigned_to'])
            );

        return $query
            ->get()
            ->groupBy('status')
            ->map(fn($tickets) => $tickets->sortByDesc('updated_at'));
    }

    public function updateTicketStatus($ticketId, $newStatus)
    {
        $ticket = Ticket::findOrFail($ticketId);
        $this->authorize('update', $ticket);

        $ticket->update([
            'status' => $newStatus,
            'updated_at' => now()
        ]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Ticket status updated successfully')
        ]);
    }

    public function getCategoriesProperty()
    {
        return Ticket::where('team_id', $this->team->id)
            ->select('category')
            ->distinct()
            ->pluck('category');
    }

    public function getTeamMembersProperty()
    {
        return $this->team->users()
            ->whereHas('roles', fn($q) => 
                $q->whereIn('name', ['support_agent', 'support_manager'])
            )
            ->get();
    }

    public function render()
    {
        return view('livewire.support.ticket-status-board');
    }
}
