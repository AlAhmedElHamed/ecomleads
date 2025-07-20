<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Audit\GetActivityLogsRequest;
use App\Http\Requests\Audit\UpdateSecuritySettingsRequest;
use App\Http\Requests\Audit\UpdateRolePermissionsRequest;
use App\Services\Audit\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AuditController extends Controller
{
    private AuditService $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    public function getActivityLogs(GetActivityLogsRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $logs = $this->auditService->getActivityLogs($team, $request->validated());

        return response()->json([
            'logs' => $logs,
            'total' => $logs->count()
        ]);
    }

    public function getSecuritySettings(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $settings = $this->auditService->getSecuritySettings($team);

        return response()->json($settings);
    }

    public function updateSecuritySettings(UpdateSecuritySettingsRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $settings = $this->auditService->updateSecuritySettings($team, $request->validated());

        return response()->json([
            'message' => 'Security settings updated successfully',
            'settings' => $settings
        ]);
    }

    public function getRolePermissions(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $permissions = $this->auditService->getRolePermissions($team);

        return response()->json($permissions);
    }

    public function updateRolePermissions(UpdateRolePermissionsRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $permissions = $this->auditService->updateRolePermissions($team, $request->validated()['roles']);

        return response()->json([
            'message' => 'Role permissions updated successfully',
            'permissions' => $permissions
        ]);
    }

    public function getAccessControlList(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $acl = $this->auditService->getAccessControlList($team);

        return response()->json($acl);
    }

    public function getSecurityAuditReport(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $report = $this->auditService->getSecurityAuditReport($team);

        return response()->json($report);
    }
}
