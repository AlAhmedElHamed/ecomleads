# Social Media Apps Setup Guide

## Facebook Integration

### 1. Create Facebook App
```bash
1. Go to https://developers.facebook.com
2. Click "Create App"
3. Select "Business" as app type
4. Fill in app details:
   - App Name: EcomLeads
   - App Contact Email: your@email.com
```

### 2. Configure App Settings
```php
// Required Permissions
- ads_management
- ads_read
- leads_retrieval
- pages_manage_ads
- pages_read_engagement

// OAuth Settings
APP_ID=your_app_id
APP_SECRET=your_app_secret
FACEBOOK_REDIRECT_URI=https://yourdomain.com/auth/facebook/callback

// Add Platform
1. Settings > Basic > Add Platform
2. Select "Website"
3. Add your domain URL
```

### 3. Configure Lead Forms
```php
// app/Services/Facebook/LeadFormService.php
public function setupWebhook()
{
    return [
        'object' => 'page',
        'callback_url' => 'https://yourdomain.com/webhook/facebook',
        'verify_token' => env('FACEBOOK_WEBHOOK_VERIFY_TOKEN'),
        'fields' => ['leadgen'],
    ];
}
```

### 4. Implement Lead Retrieval
```php
// .env configuration
FACEBOOK_APP_ID=your_app_id
FACEBOOK_APP_SECRET=your_app_secret
FACEBOOK_DEFAULT_GRAPH_VERSION=v18.0
FACEBOOK_WEBHOOK_VERIFY_TOKEN=your_webhook_token
```

## Instagram Integration

### 1. Link to Facebook
```bash
1. Go to Facebook Business Settings
2. Navigate to Instagram Accounts
3. Click "Add" and follow connection steps
```

### 2. Configure Instagram API
```php
// .env configuration
INSTAGRAM_APP_ID=your_app_id
INSTAGRAM_APP_SECRET=your_app_secret
INSTAGRAM_REDIRECT_URI=https://yourdomain.com/auth/instagram/callback
```

## LinkedIn Integration

### 1. Create LinkedIn App
```bash
1. Go to https://www.linkedin.com/developers
2. Click "Create App"
3. Fill in app details:
   - App Name: EcomLeads
   - Company: Your Company
   - Privacy Policy URL: https://yourdomain.com/privacy
```

### 2. Configure OAuth Settings
```php
// .env configuration
LINKEDIN_CLIENT_ID=your_client_id
LINKEDIN_CLIENT_SECRET=your_client_secret
LINKEDIN_REDIRECT_URI=https://yourdomain.com/auth/linkedin/callback

// Required Scopes
- r_emailaddress
- r_liteprofile
- w_member_social
- rw_ads
```

## Twitter Integration

### 1. Create Twitter App
```bash
1. Go to https://developer.twitter.com
2. Create a new app
3. Set up OAuth 2.0 settings
```

### 2. Configure API Settings
```php
// .env configuration
TWITTER_CLIENT_ID=your_client_id
TWITTER_CLIENT_SECRET=your_client_secret
TWITTER_REDIRECT_URI=https://yourdomain.com/auth/twitter/callback
TWITTER_BEARER_TOKEN=your_bearer_token
```

## TikTok Integration

### 1. Create TikTok App
```bash
1. Go to https://business.tiktok.com/developers
2. Create a new app
3. Fill in app details:
   - App Name: EcomLeads
   - App Description: Lead Generation App
   - Company Website: https://yourdomain.com
```

### 2. Configure API Settings
```php
// .env configuration
TIKTOK_APP_ID=your_app_id
TIKTOK_APP_SECRET=your_app_secret
TIKTOK_REDIRECT_URI=https://yourdomain.com/auth/tiktok/callback

// Required Permissions
- user.info.basic
- user.info.profile
- user.info.stats
- video.list
- video.publish
```

### 3. Implement Lead Generation
```php
// app/Services/SocialMedia/TikTokService.php
class TikTokService implements SocialPlatformInterface
{
    public function createLeadForm(Campaign $campaign, array $formData)
    {
        return [
            'form_name' => $formData['name'],
            'questions' => $this->prepareTikTokFormQuestions($formData['questions']),
            'privacy_policy_url' => $formData['privacy_url'],
            'cta_text' => $this->mapCtaType($formData['cta_type']),
        ];
    }

    protected function prepareTikTokFormQuestions(array $questions)
    {
        return array_map(function ($question) {
            return [
                'type' => $this->mapQuestionType($question['type']),
                'question' => $question['text'],
                'required' => $question['required'] ?? false,
            ];
        }, $questions);
    }
}
```

## Snapchat Integration

### 1. Create Snapchat App
```bash
1. Go to https://kit.snapchat.com/portal
2. Create a new app
3. Configure app settings:
   - App Name: EcomLeads
   - Organization: Your Company
   - Category: Business
```

### 2. Configure API Settings
```php
// .env configuration
SNAPCHAT_CLIENT_ID=your_client_id
SNAPCHAT_CLIENT_SECRET=your_client_secret
SNAPCHAT_REDIRECT_URI=https://yourdomain.com/auth/snapchat/callback

// Required Scopes
- snapchat-marketing-api
- leads-management
```

### 3. Lead Form Configuration
```php
// app/Services/SocialMedia/SnapchatService.php
class SnapchatService implements SocialPlatformInterface
{
    public function createLeadForm(Campaign $campaign, array $formData)
    {
        return [
            'name' => $formData['name'],
            'questions' => $this->prepareSnapchatFormQuestions($formData['questions']),
            'privacy_policy' => [
                'url' => $formData['privacy_url'],
                'version' => $formData['privacy_version'],
            ],
            'call_to_action' => $this->mapCtaType($formData['cta_type']),
            'thank_you_message' => $formData['success_message'],
        ];
    }
}
```

## Error Handling

### 1. Rate Limiting
```php
// app/Services/Social/RateLimitHandler.php
class RateLimitHandler
{
    public function handleRateLimit($platform)
    {
        return [
            'facebook' => [
                'max_requests' => 200,
                'window' => 3600,
                'retry_after' => 300,
            ],
            'instagram' => [
                'max_requests' => 100,
                'window' => 3600,
                'retry_after' => 600,
            ],
            'linkedin' => [
                'max_requests' => 100,
                'window' => 86400,
                'retry_after' => 3600,
            ],
            'twitter' => [
                'max_requests' => 450,
                'window' => 900,
                'retry_after' => 300,
            ],
            'tiktok' => [
                'max_requests' => 500,
                'window' => 3600,
                'retry_after' => 300,
            ],
            'snapchat' => [
                'max_requests' => 100,
                'window' => 3600,
                'retry_after' => 600,
            ],
        ][$platform] ?? null;
    }
}
```

### 2. Error Logging
```php
// app/Services/Social/ErrorLogger.php
class ErrorLogger
{
    public function logError($platform, $error)
    {
        Log::error("Social Media Error: {$platform}", [
            'error' => $error->getMessage(),
            'code' => $error->getCode(),
            'trace' => $error->getTraceAsString(),
        ]);

        // Alert admin if critical
        if ($this->isCriticalError($error)) {
            Notification::route('mail', config('admin.email'))
                ->notify(new SocialMediaErrorNotification($platform, $error));
        }
    }
}
```

## Security Considerations

### 1. Token Storage
```php
// config/services.php
return [
    'social' => [
        'token_encryption' => true,
        'token_expiry' => 3600,
        'secure_callbacks' => true,
    ]
];
```

### 2. Webhook Security
```php
// app/Http/Middleware/VerifySocialWebhook.php
class VerifySocialWebhook
{
    public function handle($request, Closure $next)
    {
        $signature = $request->header('X-Hub-Signature');
        if (!$this->verifySignature($request->getContent(), $signature)) {
            abort(403, 'Invalid signature');
        }
        return $next($request);
    }
}
```

## Monitoring

### 1. API Health Checks
```php
// app/Console/Commands/CheckSocialApiHealth.php
class CheckSocialApiHealth extends Command
{
    public function handle()
    {
        $platforms = ['facebook', 'instagram', 'linkedin', 'twitter', 'tiktok', 'snapchat'];
        
        foreach ($platforms as $platform) {
            try {
                $status = $this->checkApiStatus($platform);
                $this->logStatus($platform, $status);
            } catch (Exception $e) {
                $this->logError($platform, $e);
            }
        }
    }
}
```

### 2. Usage Metrics
```php
// app/Services/Social/MetricsCollector.php
class MetricsCollector
{
    public function collectMetrics()
    {
        return [
            'api_calls' => $this->getApiCalls(),
            'rate_limits' => $this->getRateLimits(),
            'error_rates' => $this->getErrorRates(),
            'response_times' => $this->getResponseTimes(),
        ];
    }
}

## Analytics & Monitoring

### 1. Campaign Analytics
```php
// app/Services/Social/AnalyticsService.php
class AnalyticsService
{
    public function getCampaignMetrics(Campaign $campaign)
    {
        return [
            'performance' => [
                'impressions' => $this->getImpressions($campaign),
                'clicks' => $this->getClicks($campaign),
                'conversions' => $this->getConversions($campaign),
                'ctr' => $this->calculateCTR($campaign),
                'cpc' => $this->calculateCPC($campaign),
                'cpa' => $this->calculateCPA($campaign),
            ],
            'leads' => [
                'total' => $this->getTotalLeads($campaign),
                'qualified' => $this->getQualifiedLeads($campaign),
                'conversion_rate' => $this->getLeadConversionRate($campaign),
                'cost_per_lead' => $this->calculateCostPerLead($campaign),
            ],
            'engagement' => [
                'likes' => $this->getEngagementMetric($campaign, 'likes'),
                'shares' => $this->getEngagementMetric($campaign, 'shares'),
                'comments' => $this->getEngagementMetric($campaign, 'comments'),
                'engagement_rate' => $this->calculateEngagementRate($campaign),
            ],
        ];
    }

    protected function calculateEngagementRate(Campaign $campaign)
    {
        $impressions = $this->getImpressions($campaign);
        if ($impressions === 0) return 0;

        $engagements = $this->getTotalEngagements($campaign);
        return ($engagements / $impressions) * 100;
    }
}
```

### 2. Performance Monitoring
```php
// app/Services/Social/MonitoringService.php
class MonitoringService
{
    public function monitorCampaignHealth()
    {
        $campaigns = Campaign::active()->get();
        
        foreach ($campaigns as $campaign) {
            $metrics = $this->checkCampaignMetrics($campaign);
            
            if ($this->hasIssues($metrics)) {
                $this->notifyTeam($campaign, $metrics);
                $this->logIssues($campaign, $metrics);
            }
        }
    }

    protected function checkCampaignMetrics(Campaign $campaign)
    {
        return [
            'spend_rate' => $this->checkSpendRate($campaign),
            'conversion_rate' => $this->checkConversionRate($campaign),
            'lead_quality' => $this->checkLeadQuality($campaign),
            'api_health' => $this->checkAPIHealth($campaign->platform),
        ];
    }

    protected function hasIssues(array $metrics)
    {
        return collect($metrics)->contains(function ($metric) {
            return $metric['status'] === 'warning' || $metric['status'] === 'critical';
        });
    }
}
```

### 3. Reporting System
```php
// app/Services/Social/ReportingService.php
class ReportingService
{
    public function generateCampaignReport(Campaign $campaign)
    {
        $data = [
            'overview' => $this->getOverview($campaign),
            'performance' => $this->getPerformanceMetrics($campaign),
            'leads' => $this->getLeadMetrics($campaign),
            'costs' => $this->getCostAnalysis($campaign),
            'recommendations' => $this->generateRecommendations($campaign),
        ];

        $report = Report::create([
            'campaign_id' => $campaign->id,
            'type' => 'campaign_performance',
            'data' => $data,
            'generated_at' => now(),
        ]);

        // Generate PDF
        $pdf = $this->generatePDF($report);

        // Send notifications
        $this->notifyStakeholders($report, $pdf);

        return $report;
    }

    protected function generateRecommendations(Campaign $campaign)
    {
        $metrics = $this->analyzeMetrics($campaign);
        
        return [
            'budget' => $this->getBudgetRecommendations($metrics),
            'targeting' => $this->getTargetingRecommendations($metrics),
            'creative' => $this->getCreativeRecommendations($metrics),
            'scheduling' => $this->getSchedulingRecommendations($metrics),
        ];
    }
}
```

### 4. Integration Health Checks
```php
// app/Console/Commands/CheckSocialIntegrationHealth.php
class CheckSocialIntegrationHealth extends Command
{
    protected $signature = 'social:health-check';
    protected $description = 'Check health of social media integrations';

    public function handle()
    {
        $platforms = [
            'facebook' => new FacebookHealthCheck(),
            'instagram' => new InstagramHealthCheck(),
            'linkedin' => new LinkedInHealthCheck(),
            'twitter' => new TwitterHealthCheck(),
            'tiktok' => new TikTokHealthCheck(),
            'snapchat' => new SnapchatHealthCheck(),
        ];

        $results = [];
        foreach ($platforms as $platform => $checker) {
            try {
                $status = $checker->check();
                $results[$platform] = $status;

                if (!$status['healthy']) {
                    $this->notifyIssue($platform, $status);
                }
            } catch (Exception $e) {
                $this->logError($platform, $e);
            }
        }

        return $results;
    }

    protected function notifyIssue($platform, $status)
    {
        Notification::route('slack', config('services.slack.webhook_url'))
            ->notify(new SocialIntegrationIssue($platform, $status));
    }
}
