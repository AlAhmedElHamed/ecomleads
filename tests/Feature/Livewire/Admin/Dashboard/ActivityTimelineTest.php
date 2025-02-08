<?php

namespace Tests\Feature\Livewire\Admin\Dashboard;

use App\Livewire\Admin\Dashboard\ActivityTimeline;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ActivityTimelineTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_shows_recent_activities()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        // Create activities
        Activity::factory()->count(15)->create([
            'causer_id' => $user->id,
            'causer_type' => User::class,
            'description' => 'Test activity'
        ]);

        Livewire::test(ActivityTimeline::class)
            ->assertSee('Test activity')
            ->assertCount('activities', 10); // Default limit is 10
    }

    /** @test */
    public function it_shows_loading_state()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        Livewire::test(ActivityTimeline::class)
            ->assertSeeHtml('wire:loading.delay')
            ->assertSeeHtml('animate-pulse');
    }

    /** @test */
    public function it_formats_activity_time_correctly()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        Activity::factory()->create([
            'causer_id' => $user->id,
            'causer_type' => User::class,
            'description' => 'Test activity',
            'created_at' => now()->subMinutes(5)
        ]);

        Livewire::test(ActivityTimeline::class)
            ->assertSee('5 minutes ago');
    }

    /** @test */
    public function it_shows_correct_icons_for_different_activities()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        Activity::factory()->create([
            'causer_id' => $user->id,
            'causer_type' => User::class,
            'description' => 'created a new lead'
        ]);

        Activity::factory()->create([
            'causer_id' => $user->id,
            'causer_type' => User::class,
            'description' => 'updated the campaign'
        ]);

        Livewire::test(ActivityTimeline::class)
            ->assertSeeHtml('heroicon-s-plus-circle')
            ->assertSeeHtml('heroicon-s-pencil');
    }

    /** @test */
    public function it_handles_errors_gracefully()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        // Force an error by creating invalid data
        Activity::factory()->create([
            'causer_type' => 'InvalidClass'
        ]);

        Livewire::test(ActivityTimeline::class)
            ->assertSee('An error occurred while loading this component');
    }
}
