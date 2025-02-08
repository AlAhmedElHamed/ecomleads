<?php

namespace App\Notifications;

use App\Models\LeadAssignment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class LeadAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected LeadAssignment $assignment;

    public function __construct(LeadAssignment $assignment)
    {
        $this->assignment = $assignment;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('leads.show', $this->assignment->lead_id);

        return (new MailMessage)
            ->subject('New Lead Assignment')
            ->line('A new lead has been assigned to you.')
            ->line('Campaign: ' . $this->assignment->lead->campaign->name)
            ->line('Lead Score: ' . $this->assignment->lead->score->total_score)
            ->line('Qualification: ' . ucfirst($this->assignment->lead->score->qualification_status))
            ->action('View Lead', $url)
            ->line('Please review and accept or reject this assignment.');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'assignment_id' => $this->assignment->id,
            'lead_id' => $this->assignment->lead_id,
            'campaign_name' => $this->assignment->lead->campaign->name,
            'score' => $this->assignment->lead->score->total_score,
            'status' => $this->assignment->lead->score->qualification_status,
            'message' => 'New lead assigned to you from ' . $this->assignment->lead->campaign->name,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'assignment_id' => $this->assignment->id,
            'lead_id' => $this->assignment->lead_id,
            'campaign_name' => $this->assignment->lead->campaign->name,
            'score' => $this->assignment->lead->score->total_score,
            'status' => $this->assignment->lead->score->qualification_status,
            'message' => 'New lead assigned to you from ' . $this->assignment->lead->campaign->name,
            'created_at' => now()->toIso8601String(),
        ]);
    }
}
