<?php

namespace Database\Factories;

use App\Models\AbTestSegment;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbTestSegmentFactory extends Factory
{
    protected $model = AbTestSegment::class;

    public function definition(): array
    {
        return [
            'ab_test_id' => \App\Models\AbTest::factory(),
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'rules' => [
                [
                    'field' => $this->faker->randomElement(['country', 'role', 'interests', 'age']),
                    'operator' => $this->faker->randomElement(['equals', 'contains', 'in', 'greater_than', 'less_than', 'between']),
                    'value' => $this->faker->word(),
                ],
            ],
        ];
    }
}
