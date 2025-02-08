<?php

namespace App\Notifications;

use App\Models\ReportExport;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ReportExportCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected ReportExport $export)
    {
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $url = Storage::temporaryUrl(
            $this->export->file_path,
            now()->addHours(24)
        );

        return (new MailMessage)
            ->subject('Your Report Export is Ready')
            ->line('Your report export has been completed and is ready for download.')
            ->line('Report: ' . $this->export->report->name)
            ->line('Format: ' . strtoupper($this->export->format))
            ->action('Download Report', $url)
            ->line('This download link will expire in 24 hours.');
    }

    public function toArray($notifiable)
    {
        return [
            'report_id' => $this->export->report_id,
            'export_id' => $this->export->id,
            'format' => $this->export->format,
            'message' => 'Your report export is ready for download.',
        ];
    }
}
