<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;

class SystemHealthAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected string $alertName,
        protected string $metricType,
        protected float $currentValue,
        protected float $threshold,
        protected string $condition
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'slack', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->error()
            ->subject('System Health Alert: ' . $this->alertName)
            ->line("A system health alert has been triggered.")
            ->line("Alert: {$this->alertName}")
            ->line("Metric: {$this->metricType}")
            ->line("Current Value: {$this->currentValue}")
            ->line("Threshold: {$this->condition} {$this->threshold}")
            ->action('View System Health', url('/admin/system-health'));
    }

    public function toSlack($notifiable): SlackMessage
    {
        return (new SlackMessage)
            ->error()
            ->content('System Health Alert Triggered')
            ->attachment(function ($attachment) {
                $attachment
                    ->title($this->alertName)
                    ->fields([
                        'Metric' => $this->metricType,
                        'Current Value' => $this->currentValue,
                        'Threshold' => "{$this->condition} {$this->threshold}",
                    ]);
            });
    }

    public function toArray($notifiable): array
    {
        return [
            'alert_name' => $this->alertName,
            'metric_type' => $this->metricType,
            'current_value' => $this->currentValue,
            'threshold' => $this->threshold,
            'condition' => $this->condition,
        ];
    }
}
