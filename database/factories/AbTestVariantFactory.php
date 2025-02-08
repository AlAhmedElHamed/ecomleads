<?php

namespace Database\Factories;

use App\Models\AbTest;
use App\Models\AbTestVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbTestVariantFactory extends Factory
{
    protected $model = AbTestVariant::class;

    public function definition(): array
    {
        return [
            'ab_test_id' => AbTest::factory(),
            'name' => $this->faker->randomElement(['A', 'B']),
            'content' => [
                'title' => $this->faker->sentence(),
                'description' => $this->faker->paragraph(),
            ],
            'metrics' => [
                'engagement_rate' => $this->faker->randomFloat(2, 0, 100),
                'bounce_rate' => $this->faker->randomFloat(2, 0, 100),
            ],
            'impressions' => $this->faker->numberBetween(1000, 10000),
            'conversions' => $this->faker->numberBetween(10, 1000),
            'conversion_rate' => $this->faker->randomFloat(2, 1, 20),
            'revenue' => $this->faker->randomFloat(2, 100, 10000),
        ];
    }

    public function withoutMetrics(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'metrics' => null,
                'impressions' => 0,
                'conversions' => 0,
                'conversion_rate' => 0,
                'revenue' => 0,
            ];
        });
    }
}
