<?php

namespace Database\Factories;

use App\Models\AbTest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbTestFactory extends Factory
{
    protected $model = AbTest::class;

    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),
            'user_id' => User::factory(),
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'type' => $this->faker->randomElement(['campaign', 'landing_page', 'ad_creative']),
            'control_variant' => 'A',
            'test_variant' => 'B',
            'status' => AbTest::STATUS_DRAFT,
            'config' => [],
            'metrics' => [],
        ];
    }

    public function running(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => AbTest::STATUS_RUNNING,
                'started_at' => now(),
            ];
        });
    }

    public function paused(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => AbTest::STATUS_PAUSED,
                'started_at' => now()->subDays(5),
            ];
        });
    }

    public function completed(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => AbTest::STATUS_COMPLETED,
                'started_at' => now()->subDays(10),
                'ended_at' => now(),
                'winner' => $this->faker->randomElement(['A', 'B']),
                'confidence_level' => $this->faker->randomFloat(2, 90, 99),
            ];
        });
    }
}
