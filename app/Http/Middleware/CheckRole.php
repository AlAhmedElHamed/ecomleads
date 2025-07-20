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

        // Debug: Log user roles and team info
        Log::info('CheckRole middleware:', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'current_team_id' => $user->currentTeam?->id,
            'required_roles' => $roles,
            'user_roles' => $user->roles->map(fn($role) => $role->name)->toArray(),
        ]);

        // Check if user has any of the required roles
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        Log::warning('CheckRole: Access denied', [
            'user_id' => $user->id,
            'required_roles' => $roles,
            'current_team_id' => $user->currentTeam?->id
        ]);

        abort(403, 'Unauthorized action.');
    }
}
