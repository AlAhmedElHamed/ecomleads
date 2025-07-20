<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Team\UpdateWorkspaceSettingsRequest;
use App\Http\Requests\Team\UpdateMemberRoleRequest;
use App\Http\Requests\Team\StoreCalendarEventRequest;
use App\Http\Requests\Team\UpdateCalendarEventRequest;
use App\Models\User;
use App\Models\TeamCalendarEvent;
use App\Services\Team\TeamWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamWorkspaceController extends Controller
{
    private TeamWorkspaceService $workspaceService;

    public function __construct(TeamWorkspaceService $workspaceService)
    {
        $this->workspaceService = $workspaceService;
    }

    public function getSettings(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $settings = $this->workspaceService->getWorkspaceSettings($team);

        return response()->json($settings);
    }

    public function updateSettings(UpdateWorkspaceSettingsRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $team = $this->workspaceService->updateWorkspaceSettings($team, $request->validated());

        return response()->json([
            'message' => 'Workspace settings updated successfully',
            'settings' => $team->settings
        ]);
    }

    public function getMembers(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $members = $this->workspaceService->getTeamMembers($team);

        return response()->json([
            'members' => $members,
            'total' => $members->count(),
            'roles' => $team->settings['permissions']['roles']
        ]);
    }

    public function updateMemberRole(UpdateMemberRoleRequest $request, User $user): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $this->workspaceService->updateMemberRole($team, $user, $request->validated()['role']);

        return response()->json([
            'message' => 'Team member role updated successfully'
        ]);
    }

    public function removeMember(User $user): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        
        if ($user->id === $team->owner_id) {
            return response()->json([
                'message' => 'Cannot remove team owner'
            ], 403);
        }

        $team->removeUser($user);

        return response()->json([
            'message' => 'Team member removed successfully'
        ]);
    }

    public function getCalendar(Request $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $filters = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'type' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id'
        ]);

        $events = $this->workspaceService->getTeamCalendar($team, $filters);

        return response()->json([
            'events' => $events,
            'total' => $events->count(),
            'filters' => $filters
        ]);
    }

    public function storeCalendarEvent(StoreCalendarEventRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $event = $this->workspaceService->createCalendarEvent($team, $request->validated());

        return response()->json($event, 201);
    }

    public function updateCalendarEvent(UpdateCalendarEventRequest $request, TeamCalendarEvent $event): JsonResponse
    {
        $this->authorize('update', $event);
        
        $event = $this->workspaceService->updateCalendarEvent($event, $request->validated());

        return response()->json($event);
    }

    public function deleteCalendarEvent(TeamCalendarEvent $event): JsonResponse
    {
        $this->authorize('delete', $event);
        
        $this->workspaceService->deleteCalendarEvent($event);

        return response()->json(null, 204);
    }

    public function getAvailableIntegrations(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        
        return response()->json([
            'integrations' => [
                'slack' => [
                    'enabled' => $team->settings['integrations']['slack']['enabled'] ?? false,
                    'webhook_url' => $team->settings['integrations']['slack']['webhook_url'] ?? null,
                    'channel' => $team->settings['integrations']['slack']['channel'] ?? null
                ],
                'google_calendar' => [
                    'enabled' => $team->settings['integrations']['google_calendar']['enabled'] ?? false,
                    'calendar_id' => $team->settings['integrations']['google_calendar']['calendar_id'] ?? null
                ],
                'microsoft_teams' => [
                    'enabled' => $team->settings['integrations']['microsoft_teams']['enabled'] ?? false,
                    'webhook_url' => $team->settings['integrations']['microsoft_teams']['webhook_url'] ?? null
                ]
            ]
        ]);
    }

    public function getActivityLog(Request $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        
        $activities = $team->activities()
            ->with('causer')
            ->when($request->has('type'), function ($query) use ($request) {
                $query->where('log_name', $request->type);
            })
            ->when($request->has('user_id'), function ($query) use ($request) {
                $query->where('causer_id', $request->user_id);
            })
            ->latest()
            ->paginate($request->per_page ?? 15);

        return response()->json($activities);
    }
}
