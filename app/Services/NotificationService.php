<?php

namespace App\Services;

use App\Models\NotificationTemplate;
use App\Models\NotificationDelivery;
use App\Models\NotificationPreference;
use App\Models\NotificationBatch;
use App\Models\User;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class NotificationService
{
    protected array $channels = ['database', 'mail', 'slack', 'sms'];

    public function send(
        string $type,
        string $event,
        User $user,
        ?Team $team = null,
        array $data = [],
        ?Carbon $scheduledFor = null
    ): ?NotificationDelivery {
        $template = $this->getTemplate($type, $event);
        if (!$template) {
            Log::warning("No template found for notification type: {$type}, event: {$event}");
            return null;
        }

        $preference = $this->getUserPreference($user, $team, $type);
        if (!$preference || !$preference->is_enabled) {
            return null;
        }

        $channels = $this->getEnabledChannels($template, $preference);
        if (empty($channels)) {
            return null;
        }

        $delivery = NotificationDelivery::create([
            'user_id' => $user->id,
            'team_id' => $team?->id,
            'type' => $type,
            'channel' => $channels[0], // Primary channel
            'status' => 'pending',
            'title' => $template->renderTitle($data),
            'body' => $template->renderBody($data),
            'data' => $data,
            'scheduled_for' => $scheduledFor ?? ($preference->canSendNow() ? null : $preference->getNextAvailableTime()),
        ]);

        if (!$delivery->scheduled_for) {
            $this->deliverNotification($delivery);
        }

        return $delivery;
    }

    public function sendBatch(
        string $type,
        string $event,
        Collection $users,
        ?Team $team = null,
        array $data = [],
        ?Carbon $scheduledFor = null
    ): ?NotificationBatch {
        $template = $this->getTemplate($type, $event);
        if (!$template) {
            Log::warning("No template found for batch notification type: {$type}, event: {$event}");
            return null;
        }

        $batch = NotificationBatch::create([
            'type' => $type,
            'status' => 'pending',
            'total_count' => $users->count(),
            'metadata' => [
                'event' => $event,
                'team_id' => $team?->id,
                'template_id' => $template->id,
            ],
        ]);

        $users->each(function ($user) use ($batch, $type, $event, $team, $data, $scheduledFor, $template) {
            $preference = $this->getUserPreference($user, $team, $type);
            if (!$preference || !$preference->is_enabled) {
                $batch->incrementErrorCount();
                return;
            }

            $channels = $this->getEnabledChannels($template, $preference);
            if (empty($channels)) {
                $batch->incrementErrorCount();
                return;
            }

            NotificationDelivery::create([
                'notification_id' => $batch->id,
                'user_id' => $user->id,
                'team_id' => $team?->id,
                'type' => $type,
                'channel' => $channels[0],
                'status' => 'pending',
                'title' => $template->renderTitle($data),
                'body' => $template->renderBody($data),
                'data' => $data,
                'scheduled_for' => $scheduledFor ?? ($preference->canSendNow() ? null : $preference->getNextAvailableTime()),
            ]);
        });

        return $batch;
    }

    public function deliverPendingNotifications()
    {
        NotificationDelivery::query()
            ->pending()
            ->where(function ($query) {
                $query->whereNull('scheduled_for')
                    ->orWhere('scheduled_for', '<=', now());
            })
            ->chunk(100, function ($deliveries) {
                foreach ($deliveries as $delivery) {
                    $this->deliverNotification($delivery);
                }
            });
    }

    protected function deliverNotification(NotificationDelivery $delivery)
    {
        try {
            $user = $delivery->user;
            $preference = $this->getUserPreference($user, $delivery->team, $delivery->type);

            if (!$preference || !$preference->canSendNow()) {
                $delivery->scheduled_for = $preference?->getNextAvailableTime();
                $delivery->save();
                return;
            }

            switch ($delivery->channel) {
                case 'database':
                    $user->notifications()->create([
                        'id' => $delivery->notification_id,
                        'type' => $delivery->type,
                        'data' => [
                            'title' => $delivery->title,
                            'body' => $delivery->body,
                            'metadata' => $delivery->data,
                        ],
                    ]);
                    break;

                case 'mail':
                    Mail::send([], [], function ($message) use ($delivery, $user) {
                        $message->to($user->email)
                            ->subject($delivery->title)
                            ->html($delivery->body);
                    });
                    break;

                case 'slack':
                    if ($slackId = $user->slack_user_id) {
                        // Implement Slack notification
                    }
                    break;

                case 'sms':
                    if ($phone = $user->phone) {
                        // Implement SMS notification
                    }
                    break;
            }

            $delivery->markAsSent();

            if ($delivery->batch_id) {
                $delivery->batch->incrementSentCount();
            }

        } catch (\Exception $e) {
            Log::error("Failed to deliver notification {$delivery->id}: " . $e->getMessage());
            $delivery->markAsFailed($e->getMessage());

            if ($delivery->batch_id) {
                $delivery->batch->incrementErrorCount();
            }
        }
    }

    protected function getTemplate(string $type, string $event): ?NotificationTemplate
    {
        return NotificationTemplate::query()
            ->active()
            ->forType($type)
            ->forEvent($event)
            ->first();
    }

    protected function getUserPreference(User $user, ?Team $team, string $type): ?NotificationPreference
    {
        return NotificationPreference::query()
            ->forUser($user->id)
            ->forTeam($team?->id)
            ->forType($type)
            ->first();
    }

    protected function getEnabledChannels(NotificationTemplate $template, NotificationPreference $preference): array
    {
        return array_values(array_intersect(
            $template->channels,
            $preference->channels
        ));
    }

    public function createDefaultPreferences(User $user, ?Team $team = null)
    {
        $defaultChannels = ['database', 'mail'];

        $defaultTypes = [
            'system' => true,
            'security' => true,
            'updates' => true,
            'marketing' => false,
        ];

        foreach ($defaultTypes as $type => $enabled) {
            NotificationPreference::create([
                'user_id' => $user->id,
                'team_id' => $team?->id,
                'notification_type' => $type,
                'channels' => $defaultChannels,
                'is_enabled' => $enabled,
            ]);
        }
    }

    public function updatePreferences(User $user, ?Team $team, array $preferences)
    {
        foreach ($preferences as $type => $settings) {
            NotificationPreference::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'team_id' => $team?->id,
                    'notification_type' => $type,
                ],
                [
                    'channels' => $settings['channels'] ?? ['database'],
                    'schedule' => $settings['schedule'] ?? null,
                    'is_enabled' => $settings['enabled'] ?? true,
                ]
            );
        }
    }
}
