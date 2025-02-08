# EcomLeads Demo Data Structure

This documentation outlines the structure and content of our demo data seeders. Each section represents a core component of the EcomLeads platform with its specific data structure and relationships.

## Table of Contents
- [Campaign & Ads](#campaign--ads)
- [Creative Studio](#creative-studio)
- [Lead Management](#lead-management)
- [Analytics & Quality](#analytics--quality)
- [User & Team Management](#user--team-management)
- [Notifications & Activity](#notifications--activity)
- [Payment & Billing](#payment--billing)
- [Security & Access](#security--access)

## Seeder Dependencies

```mermaid
graph TD
    A[RoleSeeder] --> B[UserSeeder]
    B --> C[TeamSeeder]
    C --> D[CampaignSeeder]
    D --> E[CreativeStudioSeeder]
    E --> F[LeadSeeder]
    F --> G[AnalyticsSeeder]
    G --> H[QualityMetricsSeeder]
    B --> I[NotificationSeeder]
    B --> J[PaymentSeeder]
    B --> K[SecuritySeeder]
```

## Demo Data Structure

### Campaign & Ads
Based on: `Campaign.php`, `AdSet.php`, `AdAccount.php`

```php
Demo Campaigns:
├── E-commerce Campaigns
│   ├── Product Catalog Campaigns
│   │   ├── Dynamic Product Ads
│   │   └── Collection Ads
│   └── Conversion Campaigns
│       ├── Website Conversions
│       └── Lead Generation
├── Platform Integration
│   ├── Facebook Ad Accounts
│   │   ├── Business Manager Setup
│   │   └── Pixel Configuration
│   ├── Instagram Business
│   ├── TikTok Business
│   └── Snapchat Business
└── Budget Allocations
    ├── Daily Budgets
    ├── Lifetime Budgets
    └── Budget Logs
```

### Creative Studio
Based on: `Template.php`, `Asset.php`, `Brand.php`

```php
Creative Assets:
├── Templates
│   ├── Image Templates
│   │   ├── Social Media Posts
│   │   ├── Story Templates
│   │   └── Ad Creatives
│   └── Video Templates
│       ├── Product Showcases
│       ├── Brand Stories
│       └── Ad Campaigns
├── Brand Assets
│   ├── Logo Variations
│   ├── Color Palettes
│   ├── Typography Sets
│   └── Design Elements
└── Platform Previews
    ├── Facebook Previews
    ├── Instagram Previews
    ├── TikTok Previews
    └── Snapchat Previews
```

### Lead Management
Based on: `Lead.php`, `LeadForm.php`, `LeadScore.php`

```php
Demo Leads:
├── Lead Forms
│   ├── Standard Forms
│   └── Custom Forms
├── Lead Scoring
│   ├── Scoring Rules
│   └── Quality Metrics
├── Lead Assignment
│   ├── Auto-Assignment
│   └── Manual Assignment
└── CRM Integration
    ├── Lead Mapping
    └── Sync Settings
```

### Analytics & Quality
Based on: `QualityMetric.php`, `AnalyticsTrend.php`

```php
Analytics Data:
├── Quality Metrics
│   ├── Lead Scores
│   ├── Conversion Rates
│   ├── Cost Analysis
│   └── ROI Tracking
├── Performance Trends
│   ├── Daily Metrics
│   ├── Weekly Reports
│   ├── Monthly Analysis
│   └── Custom Periods
└── Campaign Insights
    ├── Platform Performance
    ├── Creative Performance
    ├── Audience Analysis
    └── Cost Optimization
```

### User & Team Management
Based on: Role structure from `Role.php`

```php
Demo Teams:
├── Administrator Team
│   └── Full Access Admin
├── Agency Teams
│   ├── Team Owner
│   └── Marketing Managers
├── Support Team
│   └── Support Staff
└── Team Settings
    ├── Permissions
    └── Access Levels
```

### Notifications & Activity
Based on: `Notification.php`, `Activity.php`

```php
Demo Notifications:
├── System Notifications
│   ├── Campaign Updates
│   └── Performance Alerts
├── Lead Notifications
│   ├── New Leads
│   └── Lead Status Changes
└── Activity Logs
    ├── User Actions
    └── System Events
```

### Payment & Billing
Based on: `Transaction.php`, `PaymentMethod.php`

```php
Payment Data:
├── Payment Methods
│   ├── Credit Cards
│   ├── Bank Transfers
│   ├── Fawry
│   ├── Vodafone Cash
│   ├── Orange Money
│   ├── Etisalat Cash
│   └── Meeza
├── Transactions
│   ├── Successful Payments
│   ├── Failed Attempts
│   ├── Refunds
│   └── Disputes
└── Verifications
    ├── Identity Checks
    ├── Payment Verifications
    └── Security Checks
```

## Implementation Guidelines

### Factory Creation
- Each model should have its own factory
- Use realistic data patterns
- Maintain proper relationships
- Include all required fields

### Seeder Order
1. Run base seeders (roles, permissions)
2. Create user accounts
3. Set up teams and assignments
4. Create campaign structures
5. Generate creative assets
6. Add lead data
7. Generate analytics and reports
8. Add notifications and activities
9. Set up payment records

### Data Consistency
- Use consistent naming patterns
- Maintain realistic dates
- Follow business rules
- Ensure proper relationships

### Testing
- Verify all relationships
- Check data integrity
- Validate business rules
- Test all features with seeded data

## Database Seeders Documentation

### Overview
The seeding system uses Laravel's database seeder functionality with factories to generate test data that closely mirrors production data patterns.

### Core Seeders

#### User Seeder
```php
namespace Database\Seeders;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::factory()
            ->count(100)
            ->has(Profile::factory())
            ->has(Settings::factory())
            ->create();
            
        User::factory()
            ->count(10)
            ->admin()
            ->create();
    }
}
```

#### Campaign Seeder
```php
namespace Database\Seeders;

class CampaignSeeder extends Seeder
{
    public function run()
    {
        Campaign::factory()
            ->count(50)
            ->has(Metrics::factory())
            ->has(Creative::factory()->count(3))
            ->create();
    }
}
```

## Factory Definitions

### User Factory
```php
namespace Database\Factories;

class UserFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10)
        ];
    }

    public function admin()
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'admin',
                'permissions' => ['all']
            ];
        });
    }
}
```

### Campaign Factory
```php
namespace Database\Factories;

class CampaignFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->words(3, true),
            'budget' => $this->faker->randomFloat(2, 100, 10000),
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'status' => $this->faker->randomElement(['draft', 'active', 'paused', 'completed'])
        ];
    }
}
```

## Best Practices

### Data Generation
1. Use realistic data patterns
2. Maintain referential integrity
3. Follow business rules
4. Include edge cases
5. Use consistent states

### Performance
1. Use database transactions
2. Batch inserts when possible
3. Optimize relationships
4. Use chunking for large datasets
5. Clear cache after seeding

### Testing
1. Test data validity
2. Verify relationships
3. Check constraints
4. Validate business rules
5. Ensure idempotency

## Usage

### Development Environment
```bash
# Fresh database with all seeders
php artisan migrate:fresh --seed

# Run specific seeder
php artisan db:seed --class=UserSeeder

# Run seeder in testing
php artisan db:seed --env=testing
```

### Production Environment
```php
namespace Database\Seeders;

class ProductionSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            SystemSettingsSeeder::class
        ]);
    }
}
```

## Data Structure

### User Data
- Basic profile information
- Authentication details
- Preferences and settings
- Relationships and roles
- Activity history

### Campaign Data
- Campaign details
- Budget information
- Schedule settings
- Target audience
- Performance metrics

### Content Data
- Creative assets
- Templates
- Versions
- Metadata
- Usage statistics

## Maintenance

### Regular Tasks
1. Update fake data patterns
2. Verify data integrity
3. Optimize performance
4. Update documentation
5. Test consistency

### Data Cleanup
1. Remove old records
2. Clear test data
3. Reset sequences
4. Verify constraints
5. Update indexes

## Security

### Data Protection
- Mask sensitive information
- Use secure random data
- Follow privacy rules
- Implement access control
- Maintain audit logs

### Production Safety
1. Separate environments
2. Validate data
3. Control access
4. Monitor usage
5. Backup data

## Troubleshooting

### Common Issues
1. Relationship errors
2. Constraint violations
3. Performance problems
4. Memory limitations
5. Timeout issues

### Resolution Steps
1. Check logs
2. Verify data
3. Test relationships
4. Optimize queries
5. Update indexes
