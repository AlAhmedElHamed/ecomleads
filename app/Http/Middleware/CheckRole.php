<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            Log::error('CheckRole: No authenticated user found');
            abort(403, 'Unauthorized action.');
        }

        // Get the current team if it exists
        $team = $user->currentTeam;

        // Debug: Log user roles and team info
        Log::info('CheckRole middleware:', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'current_team_id' => $team?->id,
            'required_roles' => $roles,
            'user_roles' => $user->roles()->get()->map(function($role) {
                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'pivot_team_id' => $role->pivot?->team_id,
                ];
            })->toArray(),
        ]);

        // Check if user has any of the required roles
        foreach ($roles as $role) {
            $hasRole = $user->roles()
                ->where('name', $role)
                ->where(function($query) use ($team) {
                    $query->whereNull('role_user.team_id')
                          ->orWhere('role_user.team_id', $team?->id);
                })
                ->exists();

            Log::info("CheckRole: Checking role {$role}", [
                'user_id' => $user->id,
                'has_role' => $hasRole,
                'team_id' => $team?->id
            ]);

            if ($hasRole) {
                return $next($request);
            }
        }

        Log::warning('CheckRole: Access denied', [
            'user_id' => $user->id,
            'required_roles' => $roles,
            'current_team_id' => $team?->id
        ]);

        abort(403, 'Unauthorized action.');
    }
}
