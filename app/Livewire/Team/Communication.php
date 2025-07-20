<?php

declare(strict_types=1);

namespace App\Livewire\Team;

use App\Models\Message;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;

class Communication extends Component
{
    use WithPagination;

    public $messageText = '';
    public $selectedChannel = 'general';
    public $newEvent = [
        'title' => '',
        'start_date' => '',
        'end_date' => '',
        'description' => '',
    ];

    #[Title('Communication Hub')]
    public function mount()
    {
        $this->selectedChannel = session('selected_channel', 'general');
    }

    public function sendMessage()
    {
        $this->validate([
            'messageText' => 'required|min:1|max:500',
        ]);

        Message::create([
            'team_id' => Auth::user()->currentTeam->id,
            'user_id' => Auth::id(),
            'channel' => $this->selectedChannel,
            'content' => $this->messageText,
        ]);

        $this->messageText = '';
        $this->dispatch('messageSent');
    }

    public function switchChannel($channel)
    {
        $this->selectedChannel = $channel;
        session(['selected_channel' => $channel]);
        $this->resetPage();
    }

    public function createEvent()
    {
        $this->validate([
            'newEvent.title' => 'required|min:3|max:255',
            'newEvent.start_date' => 'required|date',
            'newEvent.end_date' => 'required|date|after:newEvent.start_date',
            'newEvent.description' => 'nullable|max:1000',
        ]);

        Event::create([
            'team_id' => Auth::user()->currentTeam->id,
            'user_id' => Auth::id(),
            'title' => $this->newEvent['title'],
            'start_date' => $this->newEvent['start_date'],
            'end_date' => $this->newEvent['end_date'],
            'description' => $this->newEvent['description'],
        ]);

        $this->newEvent = [
            'title' => '',
            'start_date' => '',
            'end_date' => '',
            'description' => '',
        ];

        $this->dispatch('eventCreated');
    }

    #[On('messageSent')]
    public function getMessages()
    {
        return Message::where('team_id', Auth::user()->currentTeam->id)
            ->where('channel', $this->selectedChannel)
            ->with('user')
            ->latest()
            ->paginate(50);
    }

    #[On('eventCreated')]
    public function getEvents()
    {
        return Event::where('team_id', Auth::user()->currentTeam->id)
            ->where('start_date', '>=', now()->startOfMonth())
            ->where('end_date', '<=', now()->endOfMonth()->endOfDay())
            ->with('user')
            ->get();
    }

    public function getTeamMembers()
    {
        return User::whereHas('teams', function ($query) {
            $query->where('team_id', Auth::user()->currentTeam->id);
        })->get();
    }

    public function render()
    {
        return view('livewire.team.communication', [
            'messages' => $this->getMessages(),
            'events' => $this->getEvents(),
            'teamMembers' => $this->getTeamMembers(),
            'channels' => [
                'general' => 'General',
                'leads' => 'Leads Discussion',
                'campaigns' => 'Campaign Planning',
                'support' => 'Team Support',
            ],
        ])->layout('layouts.app');
    }
}
