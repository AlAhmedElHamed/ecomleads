# LinkedIn App Integration Guide

## Prerequisites
- LinkedIn Company Page
- LinkedIn Developer Account
- Valid SSL Certificate
- Business Email Domain

## Step 1: Create LinkedIn Developer Account
1. Visit [linkedin.com/developers](https://linkedin.com/developers)
2. Sign in with LinkedIn account
3. Create a developer account
4. Verify business email

## Step 2: Create LinkedIn App
1. Go to [linkedin.com/developers/apps](https://linkedin.com/developers/apps)
2. Click "Create app"
3. Fill in app details:
   - App name: "YourBrand EcomLeads"
   - Company LinkedIn Page
   - App Logo (100x100px)
   - Business Email
   - Privacy Policy URL
   - Terms of Service URL

## Step 3: Configure App Settings
1. Go to Auth Settings
2. Add OAuth 2.0 settings:
   - Redirect URLs:
     ```
     https://your-domain.com/auth/linkedin/callback
     https://your-domain.com/api/v1/auth/linkedin/callback
     ```
3. Generate OAuth 2.0 credentials

## Step 4: Request API Access
1. Go to "Products"
2. Request access to:
   - Sign In with LinkedIn
   - Marketing Developer Platform
   - Lead Generation Forms
   - Share on LinkedIn
   - Advertising API

## Step 5: Configure App Permissions
1. Request OAuth 2.0 Scopes:
   - r_emailaddress
   - r_liteprofile
   - r_organization_social
   - w_organization_social
   - r_ads
   - w_ads
   - rw_organization_admin
   - w_member_social

## Step 6: Configure EcomLeads Settings
1. Add to `.env`:
   ```env
   LINKEDIN_CLIENT_ID=your_client_id
   LINKEDIN_CLIENT_SECRET=your_client_secret
   LINKEDIN_REDIRECT_URI=https://your-domain.com/auth/linkedin/callback
   LINKEDIN_ORGANIZATION_ID=your_organization_id
   ```

2. Update config/services.php:
   ```php
   'linkedin' => [
       'client_id' => env('LINKEDIN_CLIENT_ID'),
       'client_secret' => env('LINKEDIN_CLIENT_SECRET'),
       'redirect' => env('LINKEDIN_REDIRECT_URI'),
       'organization_id' => env('LINKEDIN_ORGANIZATION_ID'),
   ],
   ```

## Step 7: Implement Authentication
1. Create routes:
   ```php
   Route::get('/auth/linkedin', [LinkedInController::class, 'redirect']);
   Route::get('/auth/linkedin/callback', [LinkedInController::class, 'callback']);
   ```

2. Implement OAuth flow:
   ```php
   use LinkedIn\Client;

   class LinkedInController extends Controller
   {
       private $linkedin;

       public function __construct()
       {
           $this->linkedin = new Client([
               'client_id' => config('services.linkedin.client_id'),
               'client_secret' => config('services.linkedin.client_secret'),
               'redirect_uri' => config('services.linkedin.redirect'),
           ]);
       }

       public function redirect()
       {
           $scopes = [
               'r_emailaddress',
               'r_liteprofile',
               'w_member_social',
               'r_organization_social',
               'w_organization_social'
           ];
           
           return redirect($this->linkedin->getAuthorizationUrl($scopes));
       }

       public function callback(Request $request)
       {
           try {
               $token = $this->linkedin->getAccessToken($request->code);
               // Store token and proceed with user flow
           } catch(\Exception $e) {
               Log::error('LinkedIn Auth Error: ' . $e->getMessage());
               return redirect()->route('home')->with('error', 'Authentication failed');
           }
       }
   }
   ```

## Step 8: Implement Core Features

### 1. Get User Profile
```php
public function getProfile($accessToken)
{
    try {
        $this->linkedin->setAccessToken($accessToken);
        return $this->linkedin->get(
            'me?projection=(id,firstName,lastName,profilePicture(displayImage~:playableStreams))'
        );
    } catch(\Exception $e) {
        Log::error('LinkedIn Profile Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 2. Share Content
```php
public function shareContent($accessToken, $content, $visibility = 'PUBLIC')
{
    try {
        $this->linkedin->setAccessToken($accessToken);
        
        $post = [
            'author' => 'urn:li:organization:' . config('services.linkedin.organization_id'),
            'lifecycleState' => 'PUBLISHED',
            'specificContent' => [
                'com.linkedin.ugc.ShareContent' => [
                    'shareCommentary' => [
                        'text' => $content
                    ],
                    'shareMediaCategory' => 'NONE'
                ]
            ],
            'visibility' => [
                'com.linkedin.ugc.MemberNetworkVisibility' => $visibility
            ]
        ];

        return $this->linkedin->post(
            'ugcPosts',
            $post
        );
    } catch(\Exception $e) {
        Log::error('LinkedIn Share Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 3. Create Lead Gen Form
```php
public function createLeadGenForm($accessToken, $data)
{
    try {
        $this->linkedin->setAccessToken($accessToken);
        
        $form = [
            'title' => $data['title'],
            'description' => $data['description'],
            'customPrivacyPolicyUrl' => $data['privacy_url'],
            'questions' => [
                [
                    'fieldType' => 'FIRST_NAME',
                    'placeholder' => 'First Name'
                ],
                [
                    'fieldType' => 'LAST_NAME',
                    'placeholder' => 'Last Name'
                ],
                [
                    'fieldType' => 'EMAIL',
                    'placeholder' => 'Email'
                ],
                // Add custom questions
            ],
            'collectCustomQuestion' => true
        ];

        return $this->linkedin->post(
            'leadGenerationForms',
            $form
        );
    } catch(\Exception $e) {
        Log::error('LinkedIn Form Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 4. Get Form Submissions
```php
public function getFormSubmissions($accessToken, $formId)
{
    try {
        $this->linkedin->setAccessToken($accessToken);
        return $this->linkedin->get(
            'leadGenerationForms/' . $formId . '/submissions'
        );
    } catch(\Exception $e) {
        Log::error('LinkedIn Submissions Error: ' . $e->getMessage());
        throw $e;
    }
}
```

## Step 9: Implement Webhooks
1. Configure webhook URL:
   ```
   https://your-domain.com/webhooks/linkedin
   ```
2. Implement webhook handler:
   ```php
   public function handleWebhook(Request $request)
   {
       $signature = $request->header('X-LinkedIn-Signature');
       if (!$this->verifySignature($signature, $request->getContent())) {
           return response('Invalid signature', 400);
       }

       $event = $request->json();
       switch($event['type']) {
           case 'LEAD_GEN_FORM_FILLED':
               $this->handleFormSubmission($event);
               break;
           case 'ORGANIZATION_NOTIFICATION':
               $this->handleOrgNotification($event);
               break;
           // Handle other events
       }

       return response('OK', 200);
   }
   ```

## Error Handling
1. Implement error handling:
   ```php
   try {
       $response = $this->linkedin->get($endpoint);
   } catch (LinkedIn\Exception\RateLimitException $e) {
       // Handle rate limit
       Log::warning('LinkedIn Rate Limit: ' . $e->getMessage());
       sleep($e->getRetryAfter());
       return $this->retry($method, $endpoint, $params);
   } catch (LinkedIn\Exception\AuthenticationException $e) {
       // Handle auth errors
       Log::error('LinkedIn Auth Error: ' . $e->getMessage());
       $this->refreshToken();
   } catch (LinkedIn\Exception\ApiException $e) {
       // Handle API errors
       Log::error('LinkedIn API Error: ' . $e->getMessage());
       throw $e;
   }
   ```

## Rate Limits
- API calls: 100 calls/day/user
- Share API: 25 posts/day
- Implement rate limit handling:
  ```php
  private function handleRateLimit($exception)
  {
      $retryAfter = $exception->getRetryAfter() ?? 3600;
      Cache::put('linkedin_rate_limit', true, $retryAfter);
      
      if ($this->shouldRetry()) {
          sleep($retryAfter);
          return true;
      }
      
      return false;
  }
  ```

## Security Best Practices
1. Token Management:
   - Secure storage
   - Regular validation
   - Proper refresh
   - Encryption

2. Request Validation:
   - Verify webhooks
   - Validate input
   - Sanitize data
   - Rate limiting

3. Data Protection:
   - Encrypt sensitive data
   - Proper access control
   - Regular audits
   - Compliance checks

## Monitoring
1. Implement logging:
   ```php
   Log::channel('linkedin')->info('API Request', [
       'endpoint' => $endpoint,
       'params' => $params,
       'response' => $response
   ]);
   ```

2. Track metrics:
   - API usage
   - Error rates
   - Form submissions
   - Post engagement

## Best Practices
1. Cache responses
2. Handle rate limits
3. Validate content
4. Monitor quotas
5. Regular token refresh
6. Proper error handling
7. Content guidelines compliance
8. Regular SDK updates
