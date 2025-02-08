<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class NewLeadNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Lead $lead;

    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('leads.show', $this->lead->id);

        return (new MailMessage)
            ->subject('New Lead from ' . $this->lead->campaign->name)
            ->line('You have received a new lead from your campaign.')
            ->line('Campaign: ' . $this->lead->campaign->name)
            ->line('Form: ' . $this->lead->leadForm->name)
            ->line('Platform: ' . ucfirst($this->lead->campaign->platform))
            ->action('View Lead', $url)
            ->line('Thank you for using our application!');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'lead_id' => $this->lead->id,
            'campaign_id' => $this->lead->campaign_id,
            'campaign_name' => $this->lead->campaign->name,
            'form_name' => $this->lead->leadForm->name,
            'platform' => $this->lead->campaign->platform,
            'message' => 'New lead received from ' . $this->lead->campaign->name,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'lead_id' => $this->lead->id,
            'campaign_id' => $this->lead->campaign_id,
            'campaign_name' => $this->lead->campaign->name,
            'form_name' => $this->lead->leadForm->name,
            'platform' => $this->lead->campaign->platform,
            'message' => 'New lead received from ' . $this->lead->campaign->name,
            'created_at' => now()->toIso8601String(),
        ]);
    }
}
