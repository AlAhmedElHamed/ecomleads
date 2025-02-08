<?php

namespace App\Livewire\Admin\Teams;

use App\Models\Team;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ShowTeam extends Component
{
    use WithPagination;
    use AuthorizesRequests;

    public Team $team;
    public $showDeleteModal = false;
    public $showAddMemberModal = false;
    public $email = '';
    public $role = 'member';

    protected $rules = [
        'email' => 'required|email|exists:users,email',
        'role' => 'required|in:member,admin'
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function confirmDelete()
    {
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $this->authorize('delete', $this->team);
        
        $this->team->delete();
        
        session()->flash('success', 'Team deleted successfully.');
        
        return redirect()->route('admin.teams.index');
    }

    public function showAddMember()
    {
        $this->showAddMemberModal = true;
    }

    public function addMember()
    {
        $this->validate();

        $user = User::where('email', $this->email)->first();

        if ($this->team->users->contains($user)) {
            $this->addError('email', 'This user is already a member of the team.');
            return;
        }

        $this->team->users()->attach($user, ['role' => $this->role]);

        $this->reset(['email', 'role', 'showAddMemberModal']);
        $this->team->load('users'); // Refresh the relationship

        session()->flash('success', 'Team member added successfully.');
    }

    public function removeMember($userId)
    {
        if ($userId == $this->team->owner_id) {
            $this->addError('member', 'Cannot remove the team owner.');
            return;
        }

        $this->team->users()->detach($userId);
        $this->team->load('users'); // Refresh the relationship

        session()->flash('success', 'Team member removed successfully.');
    }

    public function render()
    {
        return view('livewire.admin.teams.show-team', [
            'members' => $this->team->users()->paginate(10)
        ]);
    }
}
