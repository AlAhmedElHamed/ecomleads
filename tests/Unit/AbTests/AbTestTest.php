<?php

namespace Tests\Unit\AbTests;

use App\Models\AbTest;
use App\Models\AbTestVariant;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AbTestTest extends TestCase
{
    use RefreshDatabase;

    protected AbTest $test;
    protected AbTestVariant $variantA;
    protected AbTestVariant $variantB;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $team = Team::factory()->create();

        $this->test = AbTest::factory()
            ->for($team)
            ->for($user)
            ->create([
                'control_variant' => 'A',
                'test_variant' => 'B',
                'config' => [],
                'metrics' => []
            ]);

        $this->variantA = AbTestVariant::factory()->create([
            'ab_test_id' => $this->test->id,
            'name' => 'A',
            'impressions' => 0,
            'conversions' => 0,
            'revenue' => 0
        ]);

        $this->variantB = AbTestVariant::factory()->create([
            'ab_test_id' => $this->test->id,
            'name' => 'B',
            'impressions' => 0,
            'conversions' => 0,
            'revenue' => 0
        ]);
    }

    #[Test]
    public function it_calculates_results_correctly()
    {
        // Set up test data
        $this->variantA->update([
            'impressions' => 1000,
            'conversions' => 100,
            'revenue' => 1000,
        ]);

        $this->variantB->update([
            'impressions' => 1000,
            'conversions' => 150,
            'revenue' => 1500,
        ]);

        // Calculate results
        $this->test->calculateResults();

        // Assert conversion rates
        $this->assertEquals(10.0, $this->variantA->fresh()->conversion_rate);
        $this->assertEquals(15.0, $this->variantB->fresh()->conversion_rate);

        // Assert winner
        $this->assertEquals('B', $this->test->fresh()->winner);
        $this->assertGreaterThan(0.95, $this->test->fresh()->confidence_level);
    }

    #[Test]
    public function it_handles_lifecycle_transitions_correctly()
    {
        // Test start
        $this->assertTrue($this->test->start());
        $this->assertTrue($this->test->isActive());
        $this->assertNotNull($this->test->started_at);

        // Test pause
        $this->assertTrue($this->test->pause());
        $this->assertTrue($this->test->isPaused());

        // Test resume
        $this->assertTrue($this->test->resume());
        $this->assertTrue($this->test->isActive());

        // Test stop
        $this->assertTrue($this->test->stop());
        $this->assertTrue($this->test->isCompleted());
        $this->assertNotNull($this->test->ended_at);
    }

    #[Test]
    public function it_prevents_invalid_state_transitions()
    {
        // Cannot pause a draft test
        $this->expectException(\InvalidArgumentException::class);
        $this->test->pause();

        // Cannot resume a draft test
        $this->expectException(\InvalidArgumentException::class);
        $this->test->resume();

        // Cannot stop a draft test
        $this->expectException(\InvalidArgumentException::class);
        $this->test->stop();

        // Start the test first
        $this->test->start();

        // Cannot start a running test
        $this->expectException(\InvalidArgumentException::class);
        $this->test->start();
    }

    #[Test]
    public function it_calculates_confidence_level_correctly()
    {
        // Test case 1: Clear winner
        $this->variantA->update(['impressions' => 10000, 'conversions' => 500]); // 5% conversion
        $this->variantB->update(['impressions' => 10000, 'conversions' => 1000]); // 10% conversion

        $this->test->calculateResults();
        $this->assertEquals('B', $this->test->fresh()->winner);
        $this->assertGreaterThan(0.99, $this->test->fresh()->confidence_level);

        // Test case 2: No clear winner
        $this->variantA->update(['impressions' => 100, 'conversions' => 10]); // 10% conversion
        $this->variantB->update(['impressions' => 100, 'conversions' => 11]); // 11% conversion

        $this->test->calculateResults();
        $this->assertNull($this->test->fresh()->winner);
        $this->assertLessThan(0.95, $this->test->fresh()->confidence_level);
    }

    #[Test]
    public function it_records_events_correctly()
    {
        // Record impression
        $this->variantA->recordImpression();
        $this->assertEquals(1, $this->variantA->fresh()->impressions);
        $this->assertDatabaseHas('ab_test_events', [
            'ab_test_id' => $this->test->id,
            'variant_id' => $this->variantA->id,
            'event_type' => 'impression',
        ]);

        // Record conversion
        $this->variantA->recordConversion(100);
        $this->assertEquals(1, $this->variantA->fresh()->conversions);
        $this->assertEquals(100, $this->variantA->fresh()->revenue);
        $this->assertDatabaseHas('ab_test_events', [
            'ab_test_id' => $this->test->id,
            'variant_id' => $this->variantA->id,
            'event_type' => 'conversion',
            'value' => 100,
        ]);
    }
}
