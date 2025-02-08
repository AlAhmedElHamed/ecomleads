<?php

namespace Tests\Feature\AbTests;

use App\Models\AbTest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AbTestManagerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Team $team;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->team = Team::factory()->create(['owner_id' => $this->user->id]);
        $this->user->memberTeams()->attach($this->team->id);
        $this->actingAs($this->user);
    }

    #[Test]
    public function it_can_list_ab_tests()
    {
        $test = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->create([
                'config' => [],
                'metrics' => []
            ]);

        $response = $this->get(route('ab-tests.index'));

        $response->assertOk()
            ->assertSee($test->name)
            ->assertSee($test->type);
    }

    #[Test]
    public function it_can_create_ab_test()
    {
        $testData = [
            'name' => 'Test Campaign',
            'type' => 'campaign',
            'description' => 'Test campaign description',
            'control_variant' => 'A',
            'test_variant' => 'B',
            'config' => [],
            'metrics' => [],
            'team_id' => $this->team->id,
            'user_id' => $this->user->id
        ];

        $response = $this->post(route('ab-tests.store'), $testData);

        $response->assertCreated();
        $this->assertDatabaseHas('ab_tests', [
            'name' => 'Test Campaign',
            'type' => 'campaign'
        ]);
    }

    #[Test]
    public function it_can_update_ab_test()
    {
        $test = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->configure()
            ->create();

        $updateData = [
            'name' => 'Updated Test',
            'type' => 'landing_page',
            'config' => [
                'goal' => 'revenue',
                'min_confidence' => 0.95,
                'min_sample_size' => 2000,
            ],
            'metrics' => [
                'primary' => 'revenue',
                'secondary' => ['engagement_rate'],
            ],
            'control_content' => [
                'title' => 'Updated Control',
                'description' => 'Updated control description',
            ],
            'variant_content' => [
                'title' => 'Updated Variant',
                'description' => 'Updated variant description',
            ],
        ];

        $response = $this->put(route('ab-tests.update', $test), $updateData);

        $response->assertRedirect();
        $this->assertDatabaseHas('ab_tests', [
            'id' => $test->id,
            'name' => 'Updated Test',
            'type' => 'landing_page',
        ]);
    }

    #[Test]
    public function it_can_delete_ab_test()
    {
        $test = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->configure()
            ->create();

        $response = $this->delete(route('ab-tests.destroy', $test));

        $response->assertRedirect();
        $this->assertSoftDeleted($test);
    }

    #[Test]
    public function it_can_start_ab_test()
    {
        $test = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->configure()
            ->create();

        $response = $this->post(route('ab-tests.start', $test));

        $response->assertRedirect();
        $this->assertTrue($test->fresh()->isActive());
        $this->assertNotNull($test->fresh()->started_at);
    }

    #[Test]
    public function it_can_stop_ab_test()
    {
        $test = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->configure()
            ->running()
            ->create();

        $response = $this->post(route('ab-tests.stop', $test));

        $response->assertRedirect();
        $this->assertTrue($test->fresh()->isCompleted());
        $this->assertNotNull($test->fresh()->ended_at);
    }

    #[Test]
    public function it_can_pause_ab_test()
    {
        $test = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->configure()
            ->running()
            ->create();

        $response = $this->post(route('ab-tests.pause', $test));

        $response->assertRedirect();
        $this->assertTrue($test->fresh()->isPaused());
    }

    #[Test]
    public function it_can_resume_ab_test()
    {
        $test = AbTest::factory()
            ->for($this->team)
            ->for($this->user)
            ->configure()
            ->paused()
            ->create();

        $response = $this->post(route('ab-tests.resume', $test));

        $response->assertRedirect();
        $this->assertTrue($test->fresh()->isActive());
    }
}
