<?php

namespace Tests\Feature\AbTests;

use App\Livewire\AbTests\AbTestManager;
use App\Models\AbTest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AbTestManagerLivewireTest extends TestCase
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
            ->create([
                'type' => 'campaign',
                'config' => [],
                'metrics' => []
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
    public function it_filters_tests_by_status()
    {
        $runningTest = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->running()
            ->create();

        $runningTest->variants()->createMany([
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

        Livewire::test(AbTestManager::class)
            ->set('filters.status', 'running')
            ->assertSee($runningTest->name)
            ->assertDontSee($this->test->name);
    }

    #[Test]
    public function it_filters_tests_by_type()
    {
        $landingPageTest = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->create(['type' => 'landing_page']);

        $landingPageTest->variants()->createMany([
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

        Livewire::test(AbTestManager::class)
            ->set('filters.type', 'landing_page')
            ->assertSee($landingPageTest->name)
            ->assertDontSee($this->test->name);
    }

    #[Test]
    public function it_searches_tests_by_name()
    {
        $searchableTest = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->create(['name' => 'Unique Test Name']);

        $searchableTest->variants()->createMany([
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

        Livewire::test(AbTestManager::class)
            ->set('filters.search', 'Unique')
            ->assertSee($searchableTest->name)
            ->assertDontSee($this->test->name);
    }

    #[Test]
    public function it_creates_test_with_variants()
    {
        Livewire::test(AbTestManager::class)
            ->set('form', [
                'name' => 'New Test',
                'type' => 'campaign',
                'config' => ['goal' => 'revenue'],
                'metrics' => ['primary' => 'revenue'],
                'control_content' => ['title' => 'Control'],
                'variant_content' => ['title' => 'Variant'],
                'segments' => []
            ])
            ->call('create')
            ->assertDispatched('test-created')
            ->assertSet('showCreateModal', false);

        $this->assertDatabaseHas('ab_tests', [
            'name' => 'New Test',
            'type' => 'campaign'
        ]);
    }

    #[Test]
    public function it_updates_test_with_variants()
    {
        Livewire::test(AbTestManager::class)
            ->call('edit', $this->test)
            ->assertSet('selectedTest.id', $this->test->id)
            ->set('form.name', 'Updated Name')
            ->call('update')
            ->assertDispatched('test-updated')
            ->assertSet('showEditModal', false);

        $this->assertDatabaseHas('ab_tests', [
            'id' => $this->test->id,
            'name' => 'Updated Name'
        ]);
    }

    #[Test]
    public function it_deletes_test()
    {
        Livewire::test(AbTestManager::class)
            ->call('confirmDelete', $this->test)
            ->assertSet('selectedTest.id', $this->test->id)
            ->assertSet('showDeleteModal', true)
            ->call('delete')
            ->assertDispatched('test-deleted')
            ->assertSet('showDeleteModal', false);

        $this->assertSoftDeleted($this->test);
    }

    #[Test]
    public function it_manages_test_lifecycle()
    {
        $component = Livewire::test(AbTestManager::class);

        // Start test
        $component->call('start', $this->test)
            ->assertDispatched('test-started');
        $this->assertTrue($this->test->fresh()->isActive());

        // Pause test
        $component->call('pause', $this->test)
            ->assertDispatched('test-paused');
        $this->assertTrue($this->test->fresh()->isPaused());

        // Resume test
        $component->call('resume', $this->test)
            ->assertDispatched('test-resumed');
        $this->assertTrue($this->test->fresh()->isActive());

        // Stop test
        $component->call('stop', $this->test)
            ->assertDispatched('test-stopped');
        $this->assertTrue($this->test->fresh()->isCompleted());
    }
}
