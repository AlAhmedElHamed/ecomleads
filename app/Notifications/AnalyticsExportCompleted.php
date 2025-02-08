<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class AnalyticsExportCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected string $filePath,
        protected string $filename
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $downloadUrl = Storage::temporaryUrl(
            $this->filePath,
            now()->addHours(24)
        );

        return (new MailMessage)
            ->subject('Analytics Export Completed')
            ->line('Your analytics export has been completed.')
            ->line('The file will be available for download for the next 24 hours.')
            ->action('Download Export', $downloadUrl)
            ->line('Thank you for using our application!');
    }

    public function toArray($notifiable): array
    {
        return [
            'file_path' => $this->filePath,
            'filename' => $this->filename,
            'expires_at' => now()->addHours(24)->toIso8601String(),
        ];
    }
}
