<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        
        if (!$user) {
            Log::warning('Permission check failed: No authenticated user');
            abort(403, 'Unauthorized action.');
        }

        if (!$user->hasPermission($permission)) {
            Log::warning('Permission check failed', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'required_permission' => $permission,
                'user_roles' => $user->roles->pluck('name')->toArray(),
                'user_permissions' => $user->roles->pluck('permissions')->flatten()->toArray(),
            ]);
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
