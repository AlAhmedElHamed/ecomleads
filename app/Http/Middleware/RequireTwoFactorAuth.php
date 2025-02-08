<?php

namespace App\Http\Middleware;

use App\Services\TwoFactorAuthService;
use Closure;
use Illuminate\Http\Request;

class RequireTwoFactorAuth
{
    private TwoFactorAuthService $twoFactorAuth;

    public function __construct(TwoFactorAuthService $twoFactorAuth)
    {
        $this->twoFactorAuth = $twoFactorAuth;
    }

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        if ($this->twoFactorAuth->isEnabled($user) && !$this->twoFactorAuth->isVerified($user)) {
            return redirect()->route('2fa.verify');
        }

        return $next($request);
    }
}
