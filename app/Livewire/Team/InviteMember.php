<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\User;
use App\Models\Team;
use Illuminate\Support\Facades\Mail;
use App\Mail\TeamInvitation;

class InviteMember extends Component
{
    public $email = '';
    public $role = 'member';
    public $message = '';

    protected $rules = [
        'email' => 'required|email|unique:users,email',
        'role' => 'required|in:member,admin',
        'message' => 'nullable|string|max:500'
    ];

    public function invite()
    {
        $this->validate();

        $team = auth()->user()->currentTeam;
        
        // Create invitation token
        $token = \Str::random(32);
        
        // Store invitation in database
        $invitation = $team->invitations()->create([
            'email' => $this->email,
            'role' => $this->role,
            'token' => $token,
            'invited_by' => auth()->id()
        ]);

        // Send invitation email
        Mail::to($this->email)->send(new TeamInvitation($invitation));

        $this->reset(['email', 'role', 'message']);
        
        $this->dispatch('member-invited');
        
        session()->flash('success', 'Invitation sent successfully.');
    }

    public function render()
    {
        return view('livewire.team.invite-member');
    }
}
