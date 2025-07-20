<?php

declare(strict_types=1);

namespace App\Services\Team;

use App\Models\Team;
use App\Models\User;
use App\Models\TeamCalendarEvent;
use App\Models\TeamWorkspace;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TeamWorkspaceService
{
    private const CACHE_TTL = 3600; // 1 hour

    public function getWorkspaceSettings(Team $team): array
    {
        return Cache::remember(
            "team:{$team->id}:workspace_settings",
            self::CACHE_TTL,
            fn () => [
                'general' => $team->settings['workspace'] ?? $this->getDefaultWorkspaceSettings(),
                'notifications' => $team->settings['notifications'] ?? $this->getDefaultNotificationSettings(),
                'permissions' => $team->settings['permissions'] ?? $this->getDefaultPermissionSettings(),
                'integrations' => $team->settings['integrations'] ?? [],
                'branding' => $team->settings['branding'] ?? $this->getDefaultBrandingSettings(),
                'customization' => $team->settings['customization'] ?? []
            ]
        );
    }

    public function updateWorkspaceSettings(Team $team, array $settings): Team
    {
        return DB::transaction(function () use ($team, $settings) {
            $currentSettings = $team->settings;
            
            // Update specific setting categories
            foreach ($settings as $category => $values) {
                $currentSettings[$category] = array_merge(
                    $currentSettings[$category] ?? [],
                    $values
                );
            }

            $team->update(['settings' => $currentSettings]);
            Cache::tags(["team:{$team->id}"])->flush();

            return $team->fresh();
        });
    }

    public function getTeamMembers(Team $team): Collection
    {
        return Cache::remember(
            "team:{$team->id}:members",
            self::CACHE_TTL,
            fn () => $team->allUsers()
                ->with(['roles', 'permissions'])
                ->get()
                ->map(fn ($user) => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->teamRole($team),
                    'permissions' => $user->teamPermissions($team),
                    'last_active' => $user->last_active_at,
                    'joined_at' => $user->created_at,
                    'status' => $user->status
                ])
        );
    }

    public function updateMemberRole(Team $team, User $user, string $role): void
    {
        DB::transaction(function () use ($team, $user, $role) {
            $team->users()->updateExistingPivot($user->id, ['role' => $role]);
            Cache::tags(["team:{$team->id}:members"])->flush();
        });
    }

    public function getTeamCalendar(Team $team, array $filters = []): Collection
    {
        $query = TeamCalendarEvent::where('team_id', $team->id);

        if (isset($filters['start_date'])) {
            $query->where('start_date', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('end_date', '<=', $filters['end_date']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['user_id'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('user_id', $filters['user_id'])
                    ->orWhereJsonContains('participants', $filters['user_id']);
            });
        }

        return $query->orderBy('start_date', 'asc')->get();
    }

    public function createCalendarEvent(Team $team, array $data): TeamCalendarEvent
    {
        return DB::transaction(function () use ($team, $data) {
            $event = TeamCalendarEvent::create([
                'team_id' => $team->id,
                'user_id' => auth()->id(),
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'type' => $data['type'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'location' => $data['location'] ?? null,
                'participants' => $data['participants'] ?? [],
                'metadata' => $data['metadata'] ?? [],
                'status' => $data['status'] ?? 'scheduled'
            ]);

            // Send notifications to participants
            if (!empty($data['participants'])) {
                $this->notifyEventParticipants($event, 'created');
            }

            return $event;
        });
    }

    public function updateCalendarEvent(TeamCalendarEvent $event, array $data): TeamCalendarEvent
    {
        return DB::transaction(function () use ($event, $data) {
            $oldParticipants = $event->participants;
            
            $event->update([
                'title' => $data['title'] ?? $event->title,
                'description' => $data['description'] ?? $event->description,
                'type' => $data['type'] ?? $event->type,
                'start_date' => $data['start_date'] ?? $event->start_date,
                'end_date' => $data['end_date'] ?? $event->end_date,
                'location' => $data['location'] ?? $event->location,
                'participants' => $data['participants'] ?? $event->participants,
                'metadata' => array_merge($event->metadata, $data['metadata'] ?? []),
                'status' => $data['status'] ?? $event->status
            ]);

            // Notify participants of changes
            $newParticipants = array_diff($event->participants, $oldParticipants);
            $removedParticipants = array_diff($oldParticipants, $event->participants);

            if (!empty($newParticipants)) {
                $this->notifyEventParticipants($event, 'added', $newParticipants);
            }

            if (!empty($removedParticipants)) {
                $this->notifyEventParticipants($event, 'removed', $removedParticipants);
            }

            return $event->fresh();
        });
    }

    public function deleteCalendarEvent(TeamCalendarEvent $event): void
    {
        DB::transaction(function () use ($event) {
            // Notify participants of cancellation
            $this->notifyEventParticipants($event, 'cancelled');
            
            $event->delete();
        });
    }

    private function getDefaultWorkspaceSettings(): array
    {
        return [
            'timezone' => 'UTC',
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i',
            'currency' => 'USD',
            'language' => 'en',
            'first_day_of_week' => 1, // Monday
            'working_hours' => [
                'start' => '09:00',
                'end' => '17:00'
            ],
            'working_days' => [1, 2, 3, 4, 5] // Mon-Fri
        ];
    }

    private function getDefaultNotificationSettings(): array
    {
        return [
            'email' => [
                'daily_summary' => true,
                'task_assignments' => true,
                'due_date_reminders' => true,
                'mentions' => true,
                'calendar_events' => true
            ],
            'in_app' => [
                'task_updates' => true,
                'comments' => true,
                'mentions' => true,
                'calendar_events' => true
            ],
            'slack' => [
                'enabled' => false,
                'channel' => null,
                'notifications' => []
            ]
        ];
    }

    private function getDefaultPermissionSettings(): array
    {
        return [
            'roles' => [
                'admin' => [
                    'name' => 'Administrator',
                    'permissions' => ['*']
                ],
                'manager' => [
                    'name' => 'Manager',
                    'permissions' => [
                        'view_team',
                        'manage_team_members',
                        'manage_projects',
                        'manage_tasks',
                        'view_reports',
                        'manage_calendar'
                    ]
                ],
                'member' => [
                    'name' => 'Member',
                    'permissions' => [
                        'view_team',
                        'view_projects',
                        'manage_assigned_tasks',
                        'view_calendar'
                    ]
                ]
            ],
            'custom_roles' => []
        ];
    }

    private function getDefaultBrandingSettings(): array
    {
        return [
            'logo' => null,
            'favicon' => null,
            'primary_color' => '#4f46e5',
            'secondary_color' => '#818cf8',
            'accent_color' => '#6366f1',
            'company_name' => null,
            'email_signature' => null
        ];
    }

    private function notifyEventParticipants(TeamCalendarEvent $event, string $action, array $participants = null): void
    {
        $participants = $participants ?? $event->participants;
        
        foreach ($participants as $userId) {
            $user = User::find($userId);
            if ($user) {
                // Implementation depends on your notification system
                // You might want to use Laravel's notification system here
            }
        }
    }
}
