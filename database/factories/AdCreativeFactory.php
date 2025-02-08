<?php

namespace Database\Factories;

use App\Models\AdCreative;
use App\Models\Campaign;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdCreativeFactory extends Factory
{
    protected $model = AdCreative::class;

    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'headline' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(2),
            'call_to_action' => $this->faker->randomElement(['Learn More', 'Shop Now', 'Sign Up', 'Get Offer', 'Contact Us']),
            'image_url' => null,
            'is_base' => false,
            'is_variant' => false,
            'base_creative_id' => null,
            'segment_data' => [
                'demographics' => [
                    'age' => $this->faker->randomElement(['18-24', '25-34', '35-44', '45-54', '55+']),
                    'gender' => $this->faker->randomElement(['male', 'female', 'all']),
                ],
                'interests' => $this->faker->words(3),
                'location' => $this->faker->city,
                'language' => $this->faker->languageCode,
            ],
            'brand_guidelines' => [
                'colors' => ['primary' => '#' . $this->faker->hexColor()],
                'tone' => $this->faker->randomElement(['professional', 'casual', 'friendly', 'formal']),
                'style' => $this->faker->randomElement(['modern', 'classic', 'minimalist', 'bold']),
            ],
            'platform_data' => null,
            'performance_metrics' => [
                'impressions' => $this->faker->numberBetween(1000, 100000),
                'clicks' => $this->faker->numberBetween(50, 5000),
                'conversions' => $this->faker->numberBetween(10, 1000),
                'ctr' => $this->faker->randomFloat(2, 0.5, 5),
                'conversion_rate' => $this->faker->randomFloat(2, 1, 10),
                'engagement_rate' => $this->faker->randomFloat(2, 1, 15),
            ],
        ];
    }

    public function base(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'is_base' => true,
                'is_variant' => false,
                'base_creative_id' => null,
            ];
        });
    }

    public function variant(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'is_base' => false,
                'is_variant' => true,
                'base_creative_id' => AdCreative::factory()->base(),
            ];
        });
    }
}
