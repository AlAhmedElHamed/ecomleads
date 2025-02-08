<?php

namespace App\Services\Notifications;

use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Collection;
use App\Models\User;

class NotificationService
{
    /**
     * Send a notification to a user
     */
    public function send(User $user, string $type, array $data): void
    {
        // Get user's notification preferences
        $preferences = $this->getUserNotificationPreferences($user);
        
        // Get enabled channels for this notification type
        $channels = $this->getEnabledChannels($type);
        
        // Filter channels based on user preferences
        $channels = array_intersect($channels, $preferences);
        
        // Create notification data
        $notification = [
            'type' => $type,
            'data' => $data,
            'created_at' => now(),
            'read_at' => null,
        ];
        
        // Store notification in Redis for real-time access
        $this->storeNotificationInRedis($user, $notification);
        
        // Send notification through enabled channels
        foreach ($channels as $channel) {
            $this->sendThroughChannel($user, $notification, $channel);
        }
    }

    /**
     * Get user's notification preferences
     */
    protected function getUserNotificationPreferences(User $user): array
    {
        return Cache::remember("user:{$user->id}:notification_preferences", 3600, function () use ($user) {
            return $user->notification_preferences ?? config('notifications.preferences');
        });
    }

    /**
     * Get enabled channels for a notification type
     */
    protected function getEnabledChannels(string $type): array
    {
        return config("notifications.preferences.{$type}", []);
    }

    /**
     * Store notification in Redis for real-time access
     */
    protected function storeNotificationInRedis(User $user, array $notification): void
    {
        $key = "user:{$user->id}:notifications";
        
        Redis::pipeline(function ($pipe) use ($key, $notification) {
            // Add to sorted set with timestamp as score
            $pipe->zadd($key, now()->timestamp, json_encode($notification));
            
            // Trim to last 100 notifications
            $pipe->zremrangebyrank($key, 0, -101);
            
            // Set TTL to 7 days
            $pipe->expire($key, 604800);
        });
    }

    /**
     * Send notification through a specific channel
     */
    protected function sendThroughChannel(User $user, array $notification, string $channel): void
    {
        switch ($channel) {
            case 'database':
                $this->sendToDatabase($user, $notification);
                break;
                
            case 'broadcast':
                $this->broadcast($user, $notification);
                break;
                
            case 'mail':
                $this->sendEmail($user, $notification);
                break;
                
            case 'slack':
                $this->sendToSlack($user, $notification);
                break;
        }
    }

    /**
     * Send notification to database
     */
    protected function sendToDatabase(User $user, array $notification): void
    {
        $user->notifications()->create($notification);
    }

    /**
     * Broadcast notification
     */
    protected function broadcast(User $user, array $notification): void
    {
        broadcast(new \App\Events\NotificationSent($user, $notification))->toOthers();
    }

    /**
     * Send email notification
     */
    protected function sendEmail(User $user, array $notification): void
    {
        $mailableClass = $this->getMailableClass($notification['type']);
        if ($mailableClass) {
            $user->notify(new $mailableClass($notification['data']));
        }
    }

    /**
     * Send notification to Slack
     */
    protected function sendToSlack(User $user, array $notification): void
    {
        if (config('notifications.channels.slack.enabled')) {
            $user->notify(new \App\Notifications\SlackNotification($notification));
        }
    }

    /**
     * Get mailable class for notification type
     */
    protected function getMailableClass(string $type): ?string
    {
        $map = [
            'lead_created' => \App\Mail\LeadCreatedMail::class,
            'campaign_updated' => \App\Mail\CampaignUpdatedMail::class,
            'ad_account_status_changed' => \App\Mail\AdAccountStatusChangedMail::class,
        ];

        return $map[$type] ?? null;
    }

    /**
     * Get user's unread notifications
     */
    public function getUnreadNotifications(User $user): Collection
    {
        $key = "user:{$user->id}:notifications";
        $notifications = Redis::zrevrange($key, 0, -1);
        
        return collect($notifications)->map(function ($notification) {
            return json_decode($notification, true);
        })->filter(function ($notification) {
            return is_null($notification['read_at']);
        });
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(User $user, string $notificationId): void
    {
        $key = "user:{$user->id}:notifications";
        $notification = Redis::zrange($key, $notificationId, $notificationId)[0] ?? null;
        
        if ($notification) {
            $notification = json_decode($notification, true);
            $notification['read_at'] = now();
            
            Redis::zadd($key, now()->timestamp, json_encode($notification));
        }
    }

    /**
     * Clear all notifications for a user
     */
    public function clearNotifications(User $user): void
    {
        $key = "user:{$user->id}:notifications";
        Redis::del($key);
    }
}
