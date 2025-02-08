# Twitter (X) App Integration Guide

## Prerequisites
- Twitter Developer Account
- Elevated API Access
- Valid SSL Certificate
- Business Website

## Step 1: Create Twitter Developer Account
1. Visit [developer.twitter.com](https://developer.twitter.com)
2. Click "Sign Up"
3. Complete developer portal access application:
   - Use case details
   - Intended API usage
   - Business verification

## Step 2: Create Project & App
1. Go to [developer.twitter.com/portal](https://developer.twitter.com/portal)
2. Create a new Project
3. Create an App within the project:
   - App name: "YourBrand EcomLeads"
   - Description
   - Website URL
   - Callback URLs
   - Terms of service
   - Privacy policy

## Step 3: Configure App Settings
1. Navigate to App Settings
2. Set up OAuth 2.0:
   - Type: Web App
   - Callback URLs:
     ```
     https://your-domain.com/auth/twitter/callback
     https://your-domain.com/api/v1/auth/twitter/callback
     ```
3. Generate OAuth 2.0 Client ID and Secret

## Step 4: Request API Access
1. Apply for Elevated access:
   - Business details
   - Use case description
   - Monthly tweet volume
   - Data usage plans
2. Request these permissions:
   - Tweet.Read
   - Tweet.Write
   - Users.Read
   - Offline.Access
   - Ads.Read
   - Ads.Write

## Step 5: Configure EcomLeads Settings
1. Add to `.env`:
   ```env
   TWITTER_CLIENT_ID=your_client_id
   TWITTER_CLIENT_SECRET=your_client_secret
   TWITTER_REDIRECT_URI=https://your-domain.com/auth/twitter/callback
   TWITTER_BEARER_TOKEN=your_bearer_token
   ```

2. Update config/services.php:
   ```php
   'twitter' => [
       'client_id' => env('TWITTER_CLIENT_ID'),
       'client_secret' => env('TWITTER_CLIENT_SECRET'),
       'redirect' => env('TWITTER_REDIRECT_URI'),
       'bearer_token' => env('TWITTER_BEARER_TOKEN'),
   ],
   ```

## Step 6: Implement Authentication
1. Create routes:
   ```php
   Route::get('/auth/twitter', [TwitterController::class, 'redirect']);
   Route::get('/auth/twitter/callback', [TwitterController::class, 'callback']);
   ```

2. Implement OAuth flow:
   ```php
   use Abraham\TwitterOAuth\TwitterOAuth;

   class TwitterController extends Controller
   {
       private $twitter;

       public function __construct()
       {
           $this->twitter = new TwitterOAuth(
               config('services.twitter.client_id'),
               config('services.twitter.client_secret')
           );
       }

       public function redirect()
       {
           $scopes = [
               'tweet.read',
               'tweet.write',
               'users.read',
               'offline.access'
           ];
           
           $authUrl = $this->twitter->oauth2('oauth2/authorize', [
               'response_type' => 'code',
               'client_id' => config('services.twitter.client_id'),
               'redirect_uri' => config('services.twitter.redirect'),
               'scope' => implode(' ', $scopes),
               'state' => Str::random(40)
           ]);
           
           return redirect($authUrl);
       }

       public function callback(Request $request)
       {
           try {
               $token = $this->twitter->oauth2('oauth2/token', [
                   'grant_type' => 'authorization_code',
                   'code' => $request->code,
                   'redirect_uri' => config('services.twitter.redirect')
               ]);
               
               // Store token and proceed with user flow
           } catch(\Exception $e) {
               Log::error('Twitter Auth Error: ' . $e->getMessage());
               return redirect()->route('home')->with('error', 'Authentication failed');
           }
       }
   }
   ```

## Step 7: Implement Core Features

### 1. Post Tweet
```php
public function postTweet($accessToken, $text, $media = null)
{
    try {
        $this->twitter->setOAuth2Token($accessToken);
        
        $params = ['text' => $text];
        if ($media) {
            $mediaId = $this->uploadMedia($media);
            $params['media']['media_ids'] = [$mediaId];
        }
        
        return $this->twitter->post('tweets', $params, true);
    } catch(\Exception $e) {
        Log::error('Twitter Post Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 2. Upload Media
```php
public function uploadMedia($mediaPath)
{
    try {
        $media = file_get_contents($mediaPath);
        $upload = $this->twitter->upload('media/upload', ['media' => $media]);
        return $upload->media_id_string;
    } catch(\Exception $e) {
        Log::error('Twitter Media Upload Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 3. Create Ad Campaign
```php
public function createCampaign($accessToken, $data)
{
    try {
        $this->twitter->setOAuth2Token($accessToken);
        
        return $this->twitter->post('ads/campaign/create', [
            'name' => $data['name'],
            'objective' => $data['objective'],
            'daily_budget' => $data['budget'],
            'start_time' => $data['start_time']
        ], true);
    } catch(\Exception $e) {
        Log::error('Twitter Campaign Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 4. Create Lead Generation Card
```php
public function createLeadCard($accessToken, $data)
{
    try {
        $this->twitter->setOAuth2Token($accessToken);
        
        return $this->twitter->post('ads/cards/lead_generation', [
            'name' => $data['name'],
            'title' => $data['title'],
            'cta' => $data['cta'],
            'privacy_policy_url' => $data['privacy_url'],
            'custom_key_screen_name' => true,
            'custom_key_name' => true,
            'custom_key_email' => true
        ], true);
    } catch(\Exception $e) {
        Log::error('Twitter Lead Card Error: ' . $e->getMessage());
        throw $e;
    }
}
```

## Step 8: Implement Webhooks
1. Configure webhook URL:
   ```
   https://your-domain.com/webhooks/twitter
   ```
2. Register webhook:
   ```php
   public function registerWebhook()
   {
       try {
           return $this->twitter->post('account_activity/webhooks', [
               'url' => config('app.url') . '/webhooks/twitter'
           ]);
       } catch(\Exception $e) {
           Log::error('Twitter Webhook Error: ' . $e->getMessage());
           throw $e;
       }
   }
   ```

## Error Handling
1. Implement error handling:
   ```php
   try {
       $response = $this->twitter->post($endpoint, $params);
   } catch (TwitterOAuthException $e) {
       switch($e->getCode()) {
           case 429:
               // Rate limit exceeded
               $this->handleRateLimit($e);
               break;
           case 401:
               // Authentication error
               $this->refreshToken();
               break;
           default:
               Log::error('Twitter API Error: ' . $e->getMessage());
               throw $e;
       }
   }
   ```

## Rate Limits
- API v2: 500,000 tweets/month
- Media Upload: 5MB per image
- Implement rate limit handling:
  ```php
  private function handleRateLimit($exception)
  {
      $headers = $exception->getHeaders();
      if (isset($headers['x-rate-limit-remaining'])) {
          $resetTime = $headers['x-rate-limit-reset'];
          Cache::put('twitter_rate_limit', true, $resetTime - time());
      }
  }
  ```

## Security Best Practices
1. Token Management:
   - Secure storage
   - Regular validation
   - Proper refresh flow
   - Encryption at rest

2. Request Validation:
   - Verify webhooks
   - Validate input
   - Sanitize content
   - Rate limiting

3. Content Security:
   - Media validation
   - Content moderation
   - File size limits
   - Format checking

## Monitoring
1. Implement logging:
   ```php
   Log::channel('twitter')->info('API Request', [
       'endpoint' => $endpoint,
       'params' => $params,
       'response' => $response
   ]);
   ```

2. Track metrics:
   - API usage
   - Error rates
   - Tweet performance
   - Media uploads

## Best Practices
1. Cache responses
2. Handle rate limits
3. Validate content
4. Monitor quotas
5. Regular token refresh
6. Proper error handling
7. Content guidelines compliance
8. Regular SDK updates

## API Versions
- Use Twitter API v2
- Keep track of deprecation notices
- Monitor API changes
- Update SDK regularly

## Testing
1. Unit Tests:
   - Authentication flow
   - Tweet posting
   - Media upload
   - Error handling

2. Integration Tests:
   - End-to-end flows
   - Rate limit handling
   - Webhook processing
   - Campaign creation
