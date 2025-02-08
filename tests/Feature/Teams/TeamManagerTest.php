<?php

namespace Tests\Feature\Teams;

use App\Livewire\Team\ManageTeam;
use App\Mail\TeamInvitation as TeamInvitationMail;
use App\Models\Team;
use App\Models\TeamInvitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class TeamManagerTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;
    protected Team $team;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();
        $this->team = Team::factory()->create(['owner_id' => $this->owner->id]);
    }

    public function test_owner_can_invite_new_member(): void
    {
        Mail::fake();

        $this->actingAs($this->owner);

        Livewire::test(ManageTeam::class, ['team' => $this->team])
            ->set('inviteEmail', 'test@example.com')
            ->set('inviteRole', 'member')
            ->set('invitePermissions', ['manage_campaigns'])
            ->call('invite')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('team_invitations', [
            'team_id' => $this->team->id,
            'email' => 'test@example.com',
            'role' => 'member',
        ]);

        Mail::assertSent(TeamInvitationMail::class);
    }

    public function test_owner_can_invite_existing_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->owner);

        Livewire::test(ManageTeam::class, ['team' => $this->team])
            ->set('inviteEmail', $user->email)
            ->set('inviteRole', 'member')
            ->call('invite')
            ->assertHasNoErrors();

        $this->assertTrue($this->team->hasMember($user));
    }

    public function test_cannot_invite_existing_member(): void
    {
        $member = User::factory()->create();
        $this->team->addMember($member);

        $this->actingAs($this->owner);

        Livewire::test(ManageTeam::class, ['team' => $this->team])
            ->set('inviteEmail', $member->email)
            ->set('inviteRole', 'member')
            ->call('invite')
            ->assertHasErrors('inviteEmail');
    }

    public function test_owner_can_update_member_role(): void
    {
        $member = User::factory()->create();
        $this->team->addMember($member, 'member');

        $this->actingAs($this->owner);

        Livewire::test(ManageTeam::class, ['team' => $this->team])
            ->call('updateMemberRole', $member->id, 'admin')
            ->assertOk();

        $this->assertEquals('admin', $this->team->getMemberRole($member));
    }

    public function test_owner_can_update_member_permissions(): void
    {
        $member = User::factory()->create();
        $this->team->addMember($member, 'member');

        $this->actingAs($this->owner);

        Livewire::test(ManageTeam::class, ['team' => $this->team])
            ->call('updateMemberPermissions', $member->id, ['manage_campaigns'])
            ->assertOk();

        $this->assertEquals(['manage_campaigns'], $this->team->getMemberPermissions($member));
    }

    public function test_owner_can_remove_member(): void
    {
        $member = User::factory()->create();
        $this->team->addMember($member);

        $this->actingAs($this->owner);

        Livewire::test(ManageTeam::class, ['team' => $this->team])
            ->call('removeMember', $member->id)
            ->assertOk();

        $this->assertFalse($this->team->hasMember($member));
    }

    public function test_member_cannot_manage_team(): void
    {
        $member = User::factory()->create();
        $this->team->addMember($member, 'member');

        $this->actingAs($member);

        $component = Livewire::test(ManageTeam::class, ['team' => $this->team]);
        $html = $component->html();
        
        $this->assertStringNotContainsString('wire:click="$set(\'showingInviteModal\', true)"', $html);
    }

    public function test_admin_can_manage_team(): void
    {
        $admin = User::factory()->create();
        $this->team->addMember($admin, 'admin');

        $this->actingAs($admin);

        Livewire::test(ManageTeam::class, ['team' => $this->team])
            ->assertSeeHtml('Invite Member');
    }

    /** @test */
    public function can_manage_team_members()
    {
        $team = Team::factory()->create();
        $user = User::factory()->create(['current_team_id' => $team->id]);
        
        Livewire::actingAs($user)
            ->test(ManageTeam::class, ['team' => $team])
            ->assertOk();
    }
}
