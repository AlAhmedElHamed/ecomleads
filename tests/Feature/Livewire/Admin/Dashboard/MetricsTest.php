<?php

namespace Tests\Feature\Livewire\Admin\Dashboard;

use App\Livewire\Admin\Dashboard\Metrics;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MetricsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_shows_correct_metrics()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        Lead::factory()->count(5)->create([
            'status' => 'converted',
            'value' => 100,
            'created_at' => now()->subDays(3)
        ]);

        Lead::factory()->count(3)->create([
            'status' => 'pending',
            'created_at' => now()->subDays(2)
        ]);

        Livewire::test(Metrics::class)
            ->assertSee('Total Leads')
            ->assertSee('8') // Total leads
            ->assertSee('Conversion Rate')
            ->assertSee('62.5'); // 5/8 * 100
    }

    /** @test */
    public function it_updates_metrics_when_date_range_changes()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        // Create old leads
        Lead::factory()->count(3)->create([
            'created_at' => now()->subDays(35)
        ]);

        // Create recent leads
        Lead::factory()->count(2)->create([
            'created_at' => now()->subDays(5)
        ]);

        Livewire::test(Metrics::class)
            ->assertSee('2') // Only recent leads in default 7-day range
            ->set('selectedRange', '90d')
            ->assertSee('5'); // All leads in 90-day range
    }

    /** @test */
    public function it_shows_loading_state()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        Livewire::test(Metrics::class)
            ->assertSeeHtml('wire:loading.delay')
            ->assertSeeHtml('animate-pulse');
    }

    /** @test */
    public function it_handles_errors_gracefully()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        // Force an error by creating invalid data
        Lead::factory()->create([
            'value' => 'invalid'
        ]);

        Livewire::test(Metrics::class)
            ->assertSee('An error occurred while loading this component');
    }
}
