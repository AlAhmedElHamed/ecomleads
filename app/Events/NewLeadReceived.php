<?php

namespace App\Events;

use App\Models\Lead;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewLeadReceived implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Lead $lead;

    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('team.' . $this->lead->campaign->team_id),
            new PrivateChannel('user.' . $this->lead->campaign->user_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'new-lead';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->lead->id,
            'campaign_id' => $this->lead->campaign_id,
            'campaign_name' => $this->lead->campaign->name,
            'form_name' => $this->lead->leadForm->name,
            'platform' => $this->lead->campaign->platform,
            'created_at' => $this->lead->created_at->toIso8601String(),
        ];
    }
}
