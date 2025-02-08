# TikTok App Integration Guide

## Prerequisites
- TikTok Business Account
- TikTok For Business Account
- Valid SSL Certificate
- Business Website

## Step 1: Create TikTok For Business Account
1. Visit [business.tiktok.com](https://business.tiktok.com)
2. Click "Get Started"
3. Fill in business information:
   - Business name
   - Industry
   - Contact details
   - Business website

## Step 2: Access TikTok Developer Portal
1. Go to [developers.tiktok.com](https://developers.tiktok.com)
2. Sign in with TikTok For Business account
3. Complete developer verification

## Step 3: Create TikTok App
1. Navigate to "My Apps"
2. Click "Create App"
3. Fill in app details:
   - App Name: "YourBrand EcomLeads"
   - App Description
   - App Icon (108x108px)
   - Company Website
   - Privacy Policy URL
   - Terms of Service URL

## Step 4: Configure App Settings
1. Go to App Settings
2. Add Platform:
   - Select "Web"
   - Add domains:
     ```
     your-domain.com
     api.your-domain.com
     ```
3. Configure OAuth settings:
   - Add Redirect URLs:
     ```
     https://your-domain.com/auth/tiktok/callback
     https://your-domain.com/api/v1/auth/tiktok/callback
     ```

## Step 5: Request API Access
1. Go to "Products"
2. Request access to:
   - TikTok Login Kit
   - Marketing API
   - Lead Generation API
   - Content Publishing API
3. Fill out required information for each product
4. Wait for approval

## Step 6: Configure App Permissions
1. Go to "App Settings > Permissions"
2. Request these scopes:
   - user.info.basic
   - user.info.profile
   - video.list
   - video.upload
   - user.account.basic
   - business.profile
   - ads.read
   - ads.write
   - leads.read
   - leads.write

## Step 7: Configure EcomLeads Settings
1. Add to `.env`:
   ```env
   TIKTOK_CLIENT_KEY=your_client_key
   TIKTOK_CLIENT_SECRET=your_client_secret
   TIKTOK_REDIRECT_URI=https://your-domain.com/auth/tiktok/callback
   TIKTOK_APP_ID=your_app_id
   ```

2. Update config/services.php:
   ```php
   'tiktok' => [
       'client_key' => env('TIKTOK_CLIENT_KEY'),
       'client_secret' => env('TIKTOK_CLIENT_SECRET'),
       'redirect' => env('TIKTOK_REDIRECT_URI'),
       'app_id' => env('TIKTOK_APP_ID'),
   ],
   ```

## Step 8: Implement Authentication
1. Create routes:
   ```php
   Route::get('/auth/tiktok', [TikTokController::class, 'redirect']);
   Route::get('/auth/tiktok/callback', [TikTokController::class, 'callback']);
   ```

2. Implement OAuth flow:
   ```php
   use TikTok\OpenAPI;

   class TikTokController extends Controller
   {
       private $tiktok;

       public function __construct()
       {
           $this->tiktok = new OpenAPI([
               'client_key' => config('services.tiktok.client_key'),
               'client_secret' => config('services.tiktok.client_secret'),
               'app_id' => config('services.tiktok.app_id'),
           ]);
       }

       public function redirect()
       {
           $scopes = ['user.info.basic', 'video.list', 'business.profile'];
           $state = Str::random(40);
           
           session(['tiktok_state' => $state]);
           
           return redirect($this->tiktok->getAuthorizationUrl(
               config('services.tiktok.redirect'),
               $scopes,
               $state
           ));
       }

       public function callback(Request $request)
       {
           if ($request->state !== session('tiktok_state')) {
               throw new Exception('Invalid state parameter');
           }

           try {
               $token = $this->tiktok->getAccessToken(
                   $request->code,
                   config('services.tiktok.redirect')
               );
               
               // Store token and proceed with user flow
           } catch(\Exception $e) {
               Log::error('TikTok Auth Error: ' . $e->getMessage());
               return redirect()->route('home')->with('error', 'Authentication failed');
           }
       }
   }
   ```

## Step 9: Implement Core Features

### 1. Get User Info
```php
public function getUserInfo($accessToken)
{
    try {
        return $this->tiktok->user->info([
            'access_token' => $accessToken,
            'fields' => ['open_id', 'union_id', 'avatar_url', 'display_name']
        ]);
    } catch(\Exception $e) {
        Log::error('TikTok User Info Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 2. Upload Video
```php
public function uploadVideo($accessToken, $videoPath, $title, $privacy = 'PUBLIC')
{
    try {
        // Initialize upload
        $initResponse = $this->tiktok->video->init([
            'access_token' => $accessToken,
            'source' => 'FILE',
            'privacy_level' => $privacy
        ]);

        // Upload video chunks
        $uploadId = $initResponse['upload_id'];
        $chunk_size = 5242880; // 5MB chunks
        $video = fopen($videoPath, 'rb');
        
        while (!feof($video)) {
            $chunk = fread($video, $chunk_size);
            $this->tiktok->video->fragment([
                'access_token' => $accessToken,
                'upload_id' => $uploadId,
                'chunk' => $chunk
            ]);
        }
        
        // Complete upload
        return $this->tiktok->video->complete([
            'access_token' => $accessToken,
            'upload_id' => $uploadId,
            'title' => $title
        ]);
    } catch(\Exception $e) {
        Log::error('TikTok Video Upload Error: ' . $e->getMessage());
        throw $e;
    }
}
```

### 3. Get Video List
```php
public function getVideos($accessToken, $cursor = 0, $limit = 20)
{
    try {
        return $this->tiktok->video->list([
            'access_token' => $accessToken,
            'fields' => ['id', 'title', 'cover_image_url', 'share_url', 'view_count', 'like_count'],
            'cursor' => $cursor,
            'max_count' => $limit
        ]);
    } catch(\Exception $e) {
        Log::error('TikTok Video List Error: ' . $e->getMessage());
        throw $e;
    }
}
```

## Step 10: Implement Webhooks
1. Configure webhook URL:
   ```
   https://your-domain.com/webhooks/tiktok
   ```
2. Implement webhook handler:
   ```php
   public function handleWebhook(Request $request)
   {
       $signature = $request->header('X-TikTok-Signature');
       if (!$this->verifySignature($signature, $request->getContent())) {
           return response('Invalid signature', 400);
       }

       $event = $request->json();
       switch($event['type']) {
           case 'video.upload_success':
               $this->handleVideoUpload($event);
               break;
           case 'user.unauth':
               $this->handleUserUnauth($event);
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
       $response = $this->tiktok->video->list($params);
   } catch (TikTok\Exception\RateLimitException $e) {
       // Handle rate limit
       Log::warning('TikTok Rate Limit: ' . $e->getMessage());
       sleep($e->getRetryAfter());
       return $this->getVideos($accessToken, $cursor, $limit);
   } catch (TikTok\Exception\AuthenticationException $e) {
       // Handle auth errors
       Log::error('TikTok Auth Error: ' . $e->getMessage());
       $this->refreshToken();
   } catch (TikTok\Exception\ApiException $e) {
       // Handle API errors
       Log::error('TikTok API Error: ' . $e->getMessage());
       throw $e;
   }
   ```

## Rate Limits
- Basic API: 10,000 calls/app/day
- Video Upload: 10 videos/user/day
- Implement rate limit handling:
  ```php
  private function handleRateLimit($exception)
  {
      $retryAfter = $exception->getRetryAfter() ?? 60;
      Cache::put('tiktok_rate_limit', true, $retryAfter);
      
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
   - Proper refresh flow
   - Encryption at rest

2. Request Validation:
   - Verify webhooks
   - Validate input
   - Sanitize data
   - Rate limiting

3. Content Security:
   - Validate uploads
   - Scan for malware
   - Check file types
   - Size limits

## Monitoring
1. Implement logging:
   ```php
   Log::channel('tiktok')->info('API Request', [
       'endpoint' => $endpoint,
       'params' => $params,
       'response' => $response
   ]);
   ```

2. Track metrics:
   - API usage
   - Error rates
   - Upload success
   - Rate limits

## Best Practices
1. Cache responses
2. Chunk uploads
3. Validate content
4. Monitor quotas
5. Handle errors gracefully
6. Regular SDK updates
7. Content guidelines compliance
