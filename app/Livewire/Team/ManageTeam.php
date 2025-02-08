<?php

namespace App\Livewire\Team;

use App\Models\Team;
use App\Models\User;
use App\Models\TeamInvitation;
use Illuminate\Support\Facades\Mail;
use App\Mail\TeamInvitation as TeamInvitationMail;
use Livewire\Component;
use Livewire\WithPagination;

class ManageTeam extends Component
{
    use WithPagination;

    public Team $team;
    public $showInviteModal = false;
    public $showEditMemberModal = false;
    public $showDeleteMemberModal = false;
    public $selectedMember = null;
    public $inviteEmail = '';
    public $inviteRole = 'member';
    public $invitePermissions = [];
    public $editRole = '';
    public $editPermissions = [];

    protected $rules = [
        'inviteEmail' => 'required|email',
        'inviteRole' => 'required|in:member,admin',
        'invitePermissions' => 'array',
        'invitePermissions.*' => 'string|in:manage_campaigns,manage_budgets,manage_schedules,manage_tests',
        'editRole' => 'required|in:member,admin',
        'editPermissions' => 'array',
        'editPermissions.*' => 'string|in:manage_campaigns,manage_budgets,manage_schedules,manage_tests'
    ];

    public function mount(Team $team)
    {
        $this->authorize('view', $team);
        $this->team = $team;
    }

    public function getAvailablePermissionsProperty()
    {
        return [
            'manage_campaigns' => 'Manage Campaigns',
            'manage_budgets' => 'Manage Budgets',
            'manage_schedules' => 'Manage Schedules',
            'manage_tests' => 'Manage A/B Tests'
        ];
    }

    public function getAvailableRolesProperty()
    {
        return [
            'member' => 'Team Member',
            'admin' => 'Team Admin'
        ];
    }

    public function invite()
    {
        $this->authorize('manage-members', $this->team);
        
        $this->validate([
            'inviteEmail' => 'required|email',
            'inviteRole' => 'required|in:member,admin',
            'invitePermissions' => 'array'
        ]);

        // Check if user is already a member
        $existingUser = User::where('email', $this->inviteEmail)->first();
        if ($existingUser && $this->team->hasMember($existingUser)) {
            session()->flash('error', 'This user is already a member of the team.');
            return;
        }

        // Check for pending invitation
        $pendingInvitation = $this->team->invitations()
            ->where('email', $this->inviteEmail)
            ->pending()
            ->first();

        if ($pendingInvitation) {
            session()->flash('error', 'An invitation has already been sent to this email.');
            return;
        }

        // Create invitation
        $invitation = $this->team->invitations()->create([
            'email' => $this->inviteEmail,
            'role' => $this->inviteRole,
            'permissions' => $this->invitePermissions
        ]);

        // Send invitation email
        Mail::to($this->inviteEmail)->queue(new TeamInvitationMail($invitation));

        session()->flash('success', 'Invitation sent successfully.');
        $this->showInviteModal = false;
        $this->reset(['inviteEmail', 'inviteRole', 'invitePermissions']);
    }

    public function showEditMember(User $member)
    {
        $this->authorize('manage-members', $this->team);
        
        $this->selectedMember = $member;
        $this->editRole = $this->team->getMemberRole($member);
        $this->editPermissions = $this->team->getMemberPermissions($member);
        $this->showEditMemberModal = true;
    }

    public function updateMember()
    {
        $this->authorize('manage-members', $this->team);
        
        if (!$this->selectedMember) {
            return;
        }

        $this->validate([
            'editRole' => 'required|in:member,admin',
            'editPermissions' => 'array'
        ]);

        $this->team->members()->updateExistingPivot($this->selectedMember->id, [
            'role' => $this->editRole,
            'permissions' => json_encode($this->editPermissions)
        ]);

        session()->flash('success', 'Member updated successfully.');
        $this->showEditMemberModal = false;
    }

    public function confirmDeleteMember(User $member)
    {
        $this->authorize('manage-members', $this->team);
        
        if ($this->team->isOwner($member)) {
            session()->flash('error', 'Cannot remove the team owner.');
            return;
        }

        $this->selectedMember = $member;
        $this->showDeleteMemberModal = true;
    }

    public function deleteMember()
    {
        $this->authorize('manage-members', $this->team);
        
        if (!$this->selectedMember) {
            return;
        }

        $this->team->removeMember($this->selectedMember);

        session()->flash('success', 'Member removed successfully.');
        $this->showDeleteMemberModal = false;
    }

    public function render()
    {
        $members = $this->team->members()
            ->with('profile')
            ->paginate(10);

        $pendingInvitations = $this->team->invitations()
            ->pending()
            ->latest()
            ->get();

        return view('livewire.teams.manage-team', [
            'members' => $members,
            'pendingInvitations' => $pendingInvitations
        ]);
    }
}
