# Facebook App Integration Guide

## Prerequisites
- Facebook Business Account
- Facebook Developer Account
- Business Manager Account
- Valid SSL Certificate for your domain

## Step 1: Create a Facebook Business Manager Account
1. Go to [business.facebook.com](https://business.facebook.com)
2. Click "Create Account"
3. Fill in your business information
4. Verify your business email

## Step 2: Create a Facebook Developer Account
1. Visit [developers.facebook.com](https://developers.facebook.com)
2. Click "Get Started" or "Log In"
3. Complete developer verification if prompted
4. Accept the Facebook Platform Terms

## Step 3: Create a Facebook App
1. Go to [developers.facebook.com/apps](https://developers.facebook.com/apps)
2. Click "Create App"
3. Select "Business" as the app type
4. Fill in app details:
   - App Name: "YourBrand EcomLeads"
   - App Contact Email: your-email@domain.com
   - Business Manager Account: Select your account

## Step 4: Configure Basic Settings
1. Navigate to Settings > Basic
2. Fill in required fields:
   - Privacy Policy URL
   - Terms of Service URL
   - App Icon (1024x1024px)
   - Category: "Business and Pages"

## Step 5: Add Required Products
1. Go to the Dashboard
2. Add these products:
   - Facebook Login
   - Marketing API
   - Pages API
   - Leads API
   - Business SDK

## Step 6: Configure Facebook Login
1. Go to Products > Facebook Login > Settings
2. Add OAuth Redirect URIs:
   ```
   https://your-domain.com/auth/facebook/callback
   https://your-domain.com/api/v1/auth/facebook/callback
   ```
3. Enable the following permissions:
   - email
   - pages_show_list
   - pages_read_engagement
   - pages_manage_ads
   - leads_retrieval
   - business_management
   - ads_management
   - ads_read

## Step 7: Configure Marketing API
1. Go to Products > Marketing API > Settings
2. Enable the following permissions:
   - ads_management
   - ads_read
   - business_management
   - leads_retrieval
   - pages_read_engagement
   - pages_manage_ads

## Step 8: Create System User
1. Go to Business Settings > Users > System Users
2. Click "Add" and create a System User
3. Set Access Level: Admin
4. Generate Token with the following permissions:
   - ads_management
   - business_management
   - leads_retrieval

## Step 9: Add App to Business Manager
1. Go to Business Settings > Apps
2. Click "Add" and select your app
3. Assign assets:
   - Ad Accounts
   - Pages
   - Catalogs

## Step 10: Configure App Settings in EcomLeads
1. Add the following to your `.env` file:
   ```env
   FACEBOOK_CLIENT_ID=your_app_id
   FACEBOOK_CLIENT_SECRET=your_app_secret
   FACEBOOK_REDIRECT_URI=https://your-domain.com/auth/facebook/callback
   FACEBOOK_SYSTEM_USER_TOKEN=your_system_user_token
   FACEBOOK_BUSINESS_ID=your_business_id
   ```

2. Update config/services.php:
   ```php
   'facebook' => [
       'client_id' => env('FACEBOOK_CLIENT_ID'),
       'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
       'redirect' => env('FACEBOOK_REDIRECT_URI'),
       'system_user_token' => env('FACEBOOK_SYSTEM_USER_TOKEN'),
       'business_id' => env('FACEBOOK_BUSINESS_ID'),
       'default_graph_version' => 'v18.0',
   ],
   ```

## Step 11: Test Integration
1. Verify OAuth Login:
   ```php
   Route::get('/auth/facebook', [FacebookController::class, 'redirect']);
   Route::get('/auth/facebook/callback', [FacebookController::class, 'callback']);
   ```

2. Test Lead Retrieval:
   ```php
   use Facebook\Facebook;

   $fb = new Facebook([
       'app_id' => config('services.facebook.client_id'),
       'app_secret' => config('services.facebook.client_secret'),
       'default_graph_version' => config('services.facebook.default_graph_version'),
   ]);

   $fb->setDefaultAccessToken(config('services.facebook.system_user_token'));
   ```

## Step 12: Implement Webhook
1. Go to App Dashboard > Webhooks
2. Add Subscription
3. Configure webhook URL:
   ```
   https://your-domain.com/webhooks/facebook
   ```
4. Set up verification token
5. Subscribe to events:
   - ads_activity
   - leads_retrieval
   - page_feed

## Security Considerations
1. Store tokens securely in `.env`
2. Implement rate limiting
3. Validate webhook signatures
4. Monitor API usage
5. Implement token refresh mechanism

## Error Handling
1. Implement proper error handling:
   ```php
   try {
       $response = $fb->get('/me/adaccounts');
   } catch(Facebook\Exceptions\FacebookResponseException $e) {
       // Handle API errors
       Log::error('Facebook API Error: ' . $e->getMessage());
   } catch(Facebook\Exceptions\FacebookSDKException $e) {
       // Handle SDK errors
       Log::error('Facebook SDK Error: ' . $e->getMessage());
   }
   ```

## Rate Limits
- Marketing API: 200 calls/hour per user token
- Graph API: Varies by endpoint
- Implement exponential backoff for retries

## Best Practices
1. Use batch requests when possible
2. Cache responses when appropriate
3. Implement proper logging
4. Monitor API usage
5. Keep SDK updated
6. Regular token validation
7. Implement proper error recovery
