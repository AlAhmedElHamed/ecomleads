<?php

namespace Tests\Unit\AbTests;

use App\Models\AbTest;
use App\Models\AbTestSegment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AbTestSegmentTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_evaluates_equals_rule_correctly()
    {
        $user = User::factory()->create(['country' => 'US']);
        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['field' => 'country', 'operator' => 'equals', 'value' => 'US']
            ]
        ]);

        $this->assertTrue($segment->matchesUser($user));

        $user->update(['country' => 'UK']);
        $this->assertFalse($segment->matchesUser($user));
    }

    #[Test]
    public function it_evaluates_contains_rule_correctly()
    {
        $user = User::factory()->create(['interests' => 'sports,gaming']);
        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['field' => 'interests', 'operator' => 'contains', 'value' => 'sports']
            ]
        ]);

        $this->assertTrue($segment->matchesUser($user));

        $user->update(['interests' => 'gaming,music']);
        $this->assertFalse($segment->matchesUser($user));
    }

    #[Test]
    public function it_evaluates_in_rule_correctly()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['field' => 'role', 'operator' => 'in', 'value' => ['admin', 'manager']]
            ]
        ]);

        $this->assertTrue($segment->matchesUser($user));

        $user->update(['role' => 'user']);
        $this->assertFalse($segment->matchesUser($user));
    }

    #[Test]
    public function it_evaluates_numeric_comparison_rules_correctly()
    {
        $user = User::factory()->create(['age' => 25]);
        
        // Test greater_than
        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['field' => 'age', 'operator' => 'greater_than', 'value' => 20]
            ]
        ]);
        $this->assertTrue($segment->matchesUser($user));

        // Test less_than
        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['field' => 'age', 'operator' => 'less_than', 'value' => 30]
            ]
        ]);
        $this->assertTrue($segment->matchesUser($user));

        // Test between
        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['field' => 'age', 'operator' => 'between', 'value' => [20, 30]]
            ]
        ]);
        $this->assertTrue($segment->matchesUser($user));
    }

    #[Test]
    public function it_evaluates_multiple_rules_correctly()
    {
        $user = User::factory()->create([
            'country' => 'US',
            'age' => 25,
            'interests' => 'sports,gaming'
        ]);

        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['field' => 'country', 'operator' => 'equals', 'value' => 'US'],
                ['field' => 'age', 'operator' => 'greater_than', 'value' => 20],
                ['field' => 'interests', 'operator' => 'contains', 'value' => 'sports']
            ]
        ]);

        $this->assertTrue($segment->matchesUser($user));

        $user->update(['country' => 'UK']);
        $this->assertFalse($segment->matchesUser($user));
    }

    #[Test]
    public function it_handles_invalid_rules_gracefully()
    {
        $user = User::factory()->create();
        
        // Test missing field
        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['operator' => 'equals', 'value' => 'test']
            ]
        ]);
        $this->assertFalse($segment->matchesUser($user));

        // Test missing operator
        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['field' => 'test', 'value' => 'test']
            ]
        ]);
        $this->assertFalse($segment->matchesUser($user));

        // Test invalid operator
        $segment = AbTestSegment::factory()->create([
            'rules' => [
                ['field' => 'test', 'operator' => 'invalid', 'value' => 'test']
            ]
        ]);
        $this->assertFalse($segment->matchesUser($user));
    }
}
