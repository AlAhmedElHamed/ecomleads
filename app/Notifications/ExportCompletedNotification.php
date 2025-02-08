<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class ExportCompletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected string $filename;

    public function __construct(string $filename)
    {
        $this->filename = $filename;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('exports.download', ['filename' => $this->filename]);

        return (new MailMessage)
            ->subject('Lead Export Completed')
            ->line('Your lead export has been completed successfully.')
            ->action('Download Export', $url)
            ->line('The export will be available for download for the next 24 hours.');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => 'Lead export completed successfully',
            'filename' => $this->filename,
            'download_url' => route('exports.download', ['filename' => $this->filename]),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'message' => 'Lead export completed successfully',
            'filename' => $this->filename,
            'download_url' => route('exports.download', ['filename' => $this->filename]),
            'created_at' => now()->toIso8601String(),
        ]);
    }
}
