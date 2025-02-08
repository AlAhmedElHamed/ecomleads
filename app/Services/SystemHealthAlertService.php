<?php

namespace App\Services;

use App\Models\SystemHealthAlert;
use App\Models\User;
use App\Notifications\SystemHealthAlertNotification;
use Illuminate\Support\Facades\Notification;

class SystemHealthAlertService
{
    public function checkAndNotify(string $metricType, float $value): void
    {
        $alerts = SystemHealthAlert::where('metric_type', $metricType)
            ->where('enabled', true)
            ->get();

        foreach ($alerts as $alert) {
            if ($alert->shouldTrigger($value)) {
                $this->sendNotifications($alert, $value);
                
                // Update last triggered timestamp
                $alert->update(['last_triggered_at' => now()]);
            }
        }
    }

    protected function sendNotifications(SystemHealthAlert $alert, float $currentValue): void
    {
        $notification = new SystemHealthAlertNotification(
            $alert->name,
            $alert->metric_type,
            $currentValue,
            $alert->threshold,
            $alert->condition
        );

        // Get admin users
        $adminUsers = User::role('admin')->get();

        foreach ($alert->notification_channels as $channel) {
            match ($channel) {
                'email' => Notification::send($adminUsers, $notification),
                'slack' => $this->sendSlackNotification($notification),
                default => null,
            };
        }
    }

    protected function sendSlackNotification($notification): void
    {
        // Get Slack webhook URL from config
        $webhookUrl = config('services.slack.webhook_url');
        
        if ($webhookUrl) {
            Notification::route('slack', $webhookUrl)
                ->notify($notification);
        }
    }
}
