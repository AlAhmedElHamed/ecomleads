<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\LeadCreated;
use App\Events\CampaignUpdated;
use App\Events\AdAccountStatusChanged;
use App\Listeners\SendLeadNotification;
use App\Listeners\SendCampaignUpdateNotification;
use App\Listeners\SendAdAccountStatusNotification;
use App\Services\Notifications\NotificationService;

class NotificationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(NotificationService::class, function ($app) {
            return new NotificationService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register event listeners
        Event::listen(LeadCreated::class, SendLeadNotification::class);
        Event::listen(CampaignUpdated::class, SendCampaignUpdateNotification::class);
        Event::listen(AdAccountStatusChanged::class, SendAdAccountStatusNotification::class);

        // Configure notification channels
        $this->configureNotificationChannels();
    }

    /**
     * Configure notification channels.
     */
    protected function configureNotificationChannels(): void
    {
        config([
            'notifications.channels' => [
                'database' => [
                    'enabled' => true,
                    'ttl' => 604800, // 7 days
                ],
                'broadcast' => [
                    'enabled' => true,
                    'driver' => 'pusher',
                ],
                'mail' => [
                    'enabled' => true,
                    'queue' => true,
                ],
                'slack' => [
                    'enabled' => env('SLACK_NOTIFICATIONS_ENABLED', false),
                    'webhook_url' => env('SLACK_WEBHOOK_URL'),
                ],
            ],
            'notifications.preferences' => [
                'lead_created' => ['database', 'broadcast', 'mail'],
                'campaign_updated' => ['database', 'broadcast'],
                'ad_account_status_changed' => ['database', 'broadcast', 'mail', 'slack'],
            ],
        ]);
    }
}
