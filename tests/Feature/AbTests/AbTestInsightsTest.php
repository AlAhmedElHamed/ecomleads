<?php

namespace Tests\Feature\AbTests;

use App\Livewire\AbTests\AbTestInsights;
use App\Models\AbTest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AbTestInsightsTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Team $team;
    protected AbTest $test;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->team = Team::factory()->create(['owner_id' => $this->user->id]);
        $this->user->memberTeams()->attach($this->team->id);
        $this->user->current_team_id = $this->team->id;
        $this->user->save();

        $this->test = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->running()
            ->create([
                'type' => 'campaign',
                'config' => [],
                'metrics' => [],
                'control_variant' => 'A',
                'test_variant' => 'B',
                'started_at' => now()->subDays(3),
            ]);

        $this->test->variants()->createMany([
            [
                'name' => 'A',
                'content' => ['title' => 'Control'],
                'impressions' => 1000,
                'conversions' => 100
            ],
            [
                'name' => 'B',
                'content' => ['title' => 'Variant'],
                'impressions' => 1000,
                'conversions' => 120
            ]
        ]);

        $this->actingAs($this->user);
    }

    #[Test]
    public function it_shows_metrics_overview()
    {
        Livewire::test(AbTestInsights::class)
            ->assertSee('Total Tests')
            ->assertSee('Total Impressions')
            ->assertSee('Average Improvement')
            ->assertSee('2,000') // Total impressions
            ->assertSee('20.0%'); // Improvement
    }

    #[Test]
    public function it_filters_by_timeframe()
    {
        // Create an old test
        $oldTest = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->running()
            ->create(['started_at' => now()->subDays(10)]);

        $oldTest->variants()->createMany([
            [
                'name' => 'A',
                'content' => ['title' => 'Control'],
                'impressions' => 1000,
                'conversions' => 100
            ],
            [
                'name' => 'B',
                'content' => ['title' => 'Variant'],
                'impressions' => 1000,
                'conversions' => 120
            ]
        ]);

        Livewire::test(AbTestInsights::class)
            ->set('selectedTimeframe', '7d')
            ->assertDontSee($oldTest->name)
            ->assertSee($this->test->name);
    }

    #[Test]
    public function it_filters_by_type()
    {
        // Create a different type test
        $landingTest = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->running()
            ->create(['type' => 'landing_page']);

        $landingTest->variants()->createMany([
            [
                'name' => 'A',
                'content' => ['title' => 'Control'],
                'impressions' => 1000,
                'conversions' => 100
            ],
            [
                'name' => 'B',
                'content' => ['title' => 'Variant'],
                'impressions' => 1000,
                'conversions' => 120
            ]
        ]);

        Livewire::test(AbTestInsights::class)
            ->set('selectedType', 'campaign')
            ->assertDontSee($landingTest->name)
            ->assertSee($this->test->name);
    }

    #[Test]
    public function it_calculates_metrics_correctly()
    {
        $metrics = Livewire::test(AbTestInsights::class)
            ->viewData('metrics');

        $this->assertEquals(1, $metrics['total_tests']);
        $this->assertEquals(2000, $metrics['total_impressions']);
        $this->assertEquals(220, $metrics['total_conversions']);
        $this->assertEquals(20.0, round($metrics['average_improvement'], 1));
        $this->assertEquals('campaign', $metrics['top_performing_type']);
    }
}
