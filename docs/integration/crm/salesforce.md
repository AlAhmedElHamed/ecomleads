# Salesforce Integration Guide

## Configuration

### Environment Setup
```env
SALESFORCE_CLIENT_ID=your-client-id
SALESFORCE_CLIENT_SECRET=your-client-secret
SALESFORCE_REDIRECT_URI=your-redirect-uri
SALESFORCE_LOGIN_URL=https://login.salesforce.com
```

### Service Provider
```php
// app/Providers/SalesforceServiceProvider.php
class SalesforceServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(SalesforceClient::class, function ($app) {
            return new SalesforceClient(
                config('services.salesforce.client_id'),
                config('services.salesforce.client_secret'),
                config('services.salesforce.redirect_uri')
            );
        });
    }
}
```

## Authentication

### OAuth2 Flow
```php
// app/Services/SalesforceService.php
class SalesforceService
{
    private $client;
    private $accessToken;

    public function __construct(SalesforceClient $client)
    {
        $this->client = $client;
    }

    public function getAuthUrl()
    {
        return $this->client->getAuthorizationUrl([
            'scope' => ['api', 'refresh_token'],
        ]);
    }

    public function handleCallback($code)
    {
        $token = $this->client->getAccessToken('authorization_code', [
            'code' => $code
        ]);

        return $this->storeToken($token);
    }

    private function storeToken($token)
    {
        return SalesforceToken::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'access_token' => $token->getToken(),
                'refresh_token' => $token->getRefreshToken(),
                'expires_at' => $token->getExpires(),
            ]
        );
    }
}
```

## Lead Synchronization

### Lead Mapping
```php
// app/Services/Salesforce/LeadMapper.php
class LeadMapper
{
    public function toSalesforce(Lead $lead): array
    {
        return [
            'FirstName' => $lead->first_name,
            'LastName' => $lead->last_name,
            'Email' => $lead->email,
            'Phone' => $lead->phone,
            'Company' => $lead->company_name,
            'Status' => $this->mapStatus($lead->status),
            'LeadSource' => 'EcomLeads',
            'Description' => $lead->notes,
        ];
    }

    private function mapStatus($status)
    {
        return [
            'new' => 'Open',
            'contacted' => 'Contacted',
            'qualified' => 'Qualified',
            'converted' => 'Closed - Converted',
            'lost' => 'Closed - Not Converted',
        ][$status] ?? 'Open';
    }
}
```

### Lead Sync Job
```php
// app/Jobs/SyncLeadToSalesforce.php
class SyncLeadToSalesforce implements ShouldQueue
{
    private $lead;
    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    public function handle(SalesforceClient $client, LeadMapper $mapper)
    {
        try {
            $leadData = $mapper->toSalesforce($this->lead);
            
            $response = $client->post('/services/data/v52.0/sobjects/Lead', [
                'json' => $leadData
            ]);

            $this->lead->update([
                'salesforce_id' => $response['id'],
                'last_synced_at' => now(),
            ]);

        } catch (Exception $e) {
            Log::error('Salesforce sync failed', [
                'lead_id' => $this->lead->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
```

## Campaign Integration

### Campaign Sync
```php
// app/Services/Salesforce/CampaignSync.php
class CampaignSync
{
    private $client;

    public function __construct(SalesforceClient $client)
    {
        $this->client = $client;
    }

    public function syncCampaign(Campaign $campaign)
    {
        $campaignData = [
            'Name' => $campaign->name,
            'Status' => $campaign->status,
            'StartDate' => $campaign->start_date->format('Y-m-d'),
            'EndDate' => $campaign->end_date->format('Y-m-d'),
            'Description' => $campaign->description,
            'BudgetedCost' => $campaign->budget,
            'Type' => 'Online',
        ];

        return $this->client->post('/services/data/v52.0/sobjects/Campaign', [
            'json' => $campaignData
        ]);
    }

    public function addLeadToCampaign($campaignId, $leadId)
    {
        $memberData = [
            'CampaignId' => $campaignId,
            'LeadId' => $leadId,
            'Status' => 'Sent',
        ];

        return $this->client->post('/services/data/v52.0/sobjects/CampaignMember', [
            'json' => $memberData
        ]);
    }
}
```

## Error Handling

### Exception Handler
```php
// app/Exceptions/SalesforceException.php
class SalesforceException extends Exception
{
    public $response;

    public function __construct($message, $response = null)
    {
        parent::__construct($message);
        $this->response = $response;
    }
}

// app/Services/SalesforceErrorHandler.php
class SalesforceErrorHandler
{
    public function handle(Exception $e)
    {
        if ($e instanceof RequestException) {
            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();

            switch ($statusCode) {
                case 401:
                    $this->handleAuthError();
                    break;
                case 403:
                    $this->handlePermissionError();
                    break;
                case 404:
                    $this->handleNotFoundError();
                    break;
                default:
                    $this->handleGenericError($e);
            }
        }
    }

    private function handleAuthError()
    {
        // Handle token refresh or re-authentication
    }
}
```
