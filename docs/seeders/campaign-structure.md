# Campaign & Ads Demo Data Structure

## Model Dependencies
- Campaign.php
- AdSet.php
- AdAccount.php
- Budget.php
- BudgetLog.php

## Data Structure

### 1. E-commerce Campaigns

#### Product Catalog Campaigns
```php
[
    'name' => 'Summer Collection Dynamic Ads',
    'type' => 'dynamic_product',
    'status' => 'active',
    'platform' => 'facebook',
    'budget_type' => 'daily',
    'budget_amount' => 50.00,
    'start_date' => now(),
    'end_date' => now()->addDays(30),
    'targeting' => [
        'countries' => ['US', 'CA'],
        'age_range' => ['18', '65'],
        'interests' => ['fashion', 'shopping']
    ],
    'ad_sets' => [
        [
            'name' => 'Dynamic Product Set 1',
            'optimization_goal' => 'CONVERSIONS',
            'billing_event' => 'IMPRESSIONS',
            'bid_strategy' => 'LOWEST_COST_WITHOUT_CAP'
        ]
    ]
]
```

#### Conversion Campaigns
```php
[
    'name' => 'Website Traffic Campaign',
    'type' => 'conversion',
    'status' => 'active',
    'platform' => 'facebook',
    'budget_type' => 'lifetime',
    'budget_amount' => 1000.00,
    'start_date' => now(),
    'end_date' => now()->addDays(60),
    'targeting' => [
        'countries' => ['US'],
        'age_range' => ['25', '55'],
        'interests' => ['online shopping', 'e-commerce']
    ]
]
```

### 2. Platform Integration

#### Facebook Ad Accounts
```php
[
    'platform' => 'facebook',
    'account_id' => '123456789',
    'status' => 'active',
    'name' => 'Main Facebook Ads Account',
    'currency' => 'USD',
    'timezone' => 'America/New_York',
    'business_manager_id' => '987654321',
    'pixel_id' => '123456789',
    'settings' => [
        'auto_boost_posts' => false,
        'notifications_enabled' => true
    ]
]
```

#### Instagram Business
```php
[
    'platform' => 'instagram',
    'account_id' => '987654321',
    'status' => 'active',
    'name' => 'Instagram Shopping Account',
    'connected_fb_account' => '123456789',
    'shopping_enabled' => true,
    'catalog_id' => '456789123'
]
```

### 3. Budget Allocations

#### Daily Budgets
```php
[
    'campaign_id' => 1,
    'type' => 'daily',
    'amount' => 50.00,
    'currency' => 'USD',
    'status' => 'active',
    'start_date' => now(),
    'end_date' => null,
    'settings' => [
        'auto_adjust' => true,
        'max_adjustment' => 20
    ]
]
```

#### Budget Logs
```php
[
    'budget_id' => 1,
    'previous_amount' => 45.00,
    'new_amount' => 50.00,
    'change_type' => 'auto_optimization',
    'reason' => 'Performance improvement',
    'changed_by' => 'system',
    'changed_at' => now()
]
```

## Factory Implementation

```php
class CampaignFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' ' . fake()->randomElement(['Summer', 'Winter', 'Spring', 'Fall']) . ' Campaign',
            'type' => fake()->randomElement(['dynamic_product', 'conversion', 'traffic']),
            'status' => fake()->randomElement(['draft', 'active', 'paused', 'completed']),
            'platform' => fake()->randomElement(['facebook', 'instagram', 'tiktok', 'snapchat']),
            'budget_type' => fake()->randomElement(['daily', 'lifetime']),
            'budget_amount' => fake()->randomFloat(2, 10, 1000),
            'start_date' => now(),
            'end_date' => now()->addDays(fake()->numberBetween(7, 90)),
            'targeting' => [
                'countries' => fake()->randomElements(['US', 'CA', 'UK', 'AU'], 2),
                'age_range' => [
                    fake()->numberBetween(18, 25),
                    fake()->numberBetween(26, 65)
                ],
                'interests' => fake()->randomElements([
                    'fashion', 'shopping', 'e-commerce', 'online shopping',
                    'technology', 'home decor', 'beauty', 'fitness'
                ], 3)
            ],
            'created_by' => User::factory(),
            'team_id' => Team::factory()
        ];
    }

    public function active(): self
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active'
        ]);
    }

    public function withAdSets(int $count = 2): self
    {
        return $this->has(
            AdSet::factory()
                ->count($count)
                ->state(function (array $attributes, Campaign $campaign) {
                    return [
                        'campaign_id' => $campaign->id,
                        'platform' => $campaign->platform
                    ];
                })
        );
    }
}
```

## Seeder Implementation

```php
class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo campaigns for each team
        Team::all()->each(function ($team) {
            // Product catalog campaigns
            Campaign::factory()
                ->active()
                ->withAdSets(2)
                ->count(3)
                ->create([
                    'team_id' => $team->id,
                    'type' => 'dynamic_product'
                ]);

            // Conversion campaigns
            Campaign::factory()
                ->active()
                ->withAdSets(2)
                ->count(2)
                ->create([
                    'team_id' => $team->id,
                    'type' => 'conversion'
                ]);
        });
    }
}
```
