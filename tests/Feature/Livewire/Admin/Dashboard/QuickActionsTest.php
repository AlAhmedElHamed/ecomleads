<?php

namespace Tests\Feature\Livewire\Admin\Dashboard;

use App\Livewire\Admin\Dashboard\QuickActions;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class QuickActionsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_shows_all_quick_actions()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        Livewire::test(QuickActions::class)
            ->assertSee('Add New Lead')
            ->assertSee('Create Campaign')
            ->assertSee('Generate Report')
            ->assertSee('Manage Team');
    }

    /** @test */
    public function it_shows_correct_icons_and_colors()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        Livewire::test(QuickActions::class)
            ->assertSeeHtml('heroicon-o-user-plus')
            ->assertSeeHtml('text-blue-500')
            ->assertSeeHtml('heroicon-o-megaphone')
            ->assertSeeHtml('text-purple-500');
    }

    /** @test */
    public function it_has_correct_routes()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        $component = Livewire::test(QuickActions::class);
        
        $actions = $component->get('actions');
        
        $this->assertEquals('admin.leads.create', $actions[0]['route']);
        $this->assertEquals('admin.campaigns.create', $actions[1]['route']);
        $this->assertEquals('admin.reports.create', $actions[2]['route']);
        $this->assertEquals('admin.team.index', $actions[3]['route']);
    }

    /** @test */
    public function it_shows_action_descriptions()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        Livewire::test(QuickActions::class)
            ->assertSee('Create a new lead in the system')
            ->assertSee('Start a new marketing campaign')
            ->assertSee('Create a custom analytics report')
            ->assertSee('Add or update team members');
    }

    /** @test */
    public function it_handles_errors_gracefully()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        // Mock an error in the component
        $mock = $this->partialMock(QuickActions::class, function ($mock) {
            $mock->shouldReceive('actions')->andThrow(new \Exception('Test error'));
        });

        Livewire::test($mock)
            ->assertSee('An error occurred while loading this component');
    }
}
