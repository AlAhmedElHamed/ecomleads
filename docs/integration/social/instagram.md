# Instagram App Integration Guide

## Prerequisites
- Facebook Business Account (Instagram is managed through Facebook)
- Instagram Business Account
- Facebook Developer Account
- Valid SSL Certificate

## Step 1: Set Up Instagram Business Account
1. Create or convert to Instagram Business Account:
   - Open Instagram app
   - Go to Settings
   - Select "Account"
   - Tap "Switch to Professional Account"
   - Choose "Business"
   - Connect to Facebook Page

## Step 2: Connect to Facebook Business Manager
1. Go to [business.facebook.com](https://business.facebook.com)
2. Navigate to Business Settings
3. Select "Instagram accounts"
4. Click "Add"
5. Follow prompts to connect Instagram account

## Step 3: Create Facebook App
1. Visit [developers.facebook.com/apps](https://developers.facebook.com/apps)
2. Click "Create App"
3. Select "Business"
4. Fill in app details:
   - App Name: "YourBrand EcomLeads Instagram"
   - App Contact Email
   - Business Manager Account

## Step 4: Configure App Settings
1. Go to Settings > Basic
2. Add required details:
   - Privacy Policy URL
   - Terms of Service URL
   - App Icon (1024x1024px)

## Step 5: Add Required Products
1. From the Dashboard, add:
   - Instagram Graph API
   - Instagram Basic Display API
   - Marketing API
   - Leads API

## Step 6: Configure Instagram Graph API
1. Go to Products > Instagram Graph API
2. Add permissions:
   - instagram_basic
   - instagram_content_publish
   - instagram_manage_comments
   - instagram_manage_insights
   - pages_show_list
   - pages_read_engagement

## Step 7: Configure Basic Display API
1. Go to Products > Instagram Basic Display
2. Add OAuth Redirect URIs:
   ```
   https://your-domain.com/auth/instagram/callback
   https://your-domain.com/api/v1/auth/instagram/callback
   ```
3. Configure Client OAuth Settings:
   - Valid OAuth Redirect URIs
   - Deauthorize Callback URL
   - Data Deletion Request URL

## Step 8: Generate Access Tokens
1. Go to Instagram Graph API > Basic Display
2. Generate User Token
3. Exchange for Long-Lived Token
4. Store securely

## Step 9: Configure EcomLeads Settings
1. Add to `.env`:
   ```env
   INSTAGRAM_CLIENT_ID=your_app_id
   INSTAGRAM_CLIENT_SECRET=your_app_secret
   INSTAGRAM_REDIRECT_URI=https://your-domain.com/auth/instagram/callback
   INSTAGRAM_GRAPH_VERSION=v18.0
   ```

2. Update config/services.php:
   ```php
   'instagram' => [
       'client_id' => env('INSTAGRAM_CLIENT_ID'),
       'client_secret' => env('INSTAGRAM_CLIENT_SECRET'),
       'redirect' => env('INSTAGRAM_REDIRECT_URI'),
       'graph_version' => env('INSTAGRAM_GRAPH_VERSION'),
   ],
   ```

## Step 10: Implement Authentication
1. Create routes:
   ```php
   Route::get('/auth/instagram', [InstagramController::class, 'redirect']);
   Route::get('/auth/instagram/callback', [InstagramController::class, 'callback']);
   ```

2. Implement OAuth flow:
   ```php
   use Facebook\Facebook;

   class InstagramController extends Controller
   {
       private $fb;

       public function __construct()
       {
           $this->fb = new Facebook([
               'app_id' => config('services.instagram.client_id'),
               'app_secret' => config('services.instagram.client_secret'),
               'default_graph_version' => config('services.instagram.graph_version'),
           ]);
       }

       public function redirect()
       {
           $helper = $this->fb->getRedirectLoginHelper();
           $permissions = ['instagram_basic', 'instagram_content_publish'];
           $redirectUrl = config('services.instagram.redirect');
           
           return redirect($helper->getLoginUrl($redirectUrl, $permissions));
       }

       public function callback(Request $request)
       {
           $helper = $this->fb->getRedirectLoginHelper();
           try {
               $accessToken = $helper->getAccessToken();
               // Store token and proceed with user flow
           } catch(\Exception $e) {
               Log::error('Instagram Auth Error: ' . $e->getMessage());
               return redirect()->route('home')->with('error', 'Authentication failed');
           }
       }
   }
   ```

## Step 11: Implement Core Features

### 1. Fetch User Profile
```php
public function getProfile($accessToken)
{
    try {
        $response = $this->fb->get('/me?fields=id,username,account_type,media_count', $accessToken);
        return $response->getGraphUser();
    } catch(\Exception $e) {
        Log::error('Instagram Profile Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 2. Get Media Items
```php
public function getMedia($accessToken, $limit = 25)
{
    try {
        $response = $this->fb->get('/me/media?fields=id,caption,media_type,media_url,thumbnail_url,permalink,timestamp&limit=' . $limit, $accessToken);
        return $response->getGraphEdge();
    } catch(\Exception $e) {
        Log::error('Instagram Media Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 3. Post Media
```php
public function postMedia($accessToken, $imageUrl, $caption)
{
    try {
        // Create container
        $response = $this->fb->post('/me/media', [
            'image_url' => $imageUrl,
            'caption' => $caption
        ], $accessToken);
        
        $mediaId = $response->getGraphNode()['id'];
        
        // Publish container
        return $this->fb->post('/me/media_publish', [
            'creation_id' => $mediaId
        ], $accessToken);
    } catch(\Exception $e) {
        Log::error('Instagram Post Error: ' . $e->getMessage());
        throw $e;
    }
}
```

## Step 12: Implement Webhooks
1. Configure webhook URL:
   ```
   https://your-domain.com/webhooks/instagram
   ```
2. Subscribe to fields:
   - mentions
   - comments
   - stories
   - media

## Error Handling
1. Implement comprehensive error handling:
   ```php
   try {
       $response = $this->fb->get('/me/media');
   } catch(Facebook\Exceptions\FacebookResponseException $e) {
       switch($e->getCode()) {
           case 190:
               // Invalid/Expired token
               $this->refreshToken();
               break;
           case 4:
               // Rate limit
               $this->handleRateLimit($e);
               break;
           default:
               Log::error('Instagram API Error: ' . $e->getMessage());
               throw $e;
       }
   }
   ```

## Rate Limits
- Basic Display API: 200 calls/user/hour
- Graph API: Varies by endpoint
- Implement rate limit handling:
  ```php
  private function handleRateLimit($exception)
  {
      $headers = $exception->getResponseHeaders();
      if (isset($headers['x-rate-limit-remaining'])) {
          // Handle rate limit
          $retryAfter = $headers['x-rate-limit-reset'] ?? 3600;
          Cache::put('instagram_rate_limit', true, $retryAfter);
      }
  }
  ```

## Security Best Practices
1. Token Management:
   - Store tokens securely
   - Implement token refresh
   - Regular token validation
   - Secure token transmission

2. Request Validation:
   - Validate webhook signatures
   - Sanitize input data
   - Validate media URLs

3. Error Recovery:
   - Implement retry mechanism
   - Handle rate limits
   - Log errors properly

## Monitoring
1. Implement logging:
   ```php
   Log::channel('instagram')->info('API Request', [
       'endpoint' => $endpoint,
       'params' => $params,
       'response_code' => $response->getHttpStatusCode()
   ]);
   ```

2. Monitor metrics:
   - API response times
   - Error rates
   - Rate limit usage
   - Token expiration

## Best Practices
1. Cache responses when possible
2. Use batch requests
3. Implement proper pagination
4. Regular SDK updates
5. Monitor API changes
6. Implement proper error recovery
7. Use proper media formats
