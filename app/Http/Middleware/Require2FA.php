<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\TwoFactorAuthService;

class Require2FA
{
    private TwoFactorAuthService $twoFactorAuth;

    public function __construct(TwoFactorAuthService $twoFactorAuth)
    {
        $this->twoFactorAuth = $twoFactorAuth;
    }

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || !$this->twoFactorAuth->isEnabled($user)) {
            return $next($request);
        }

        if (!$this->twoFactorAuth->isVerified($user)) {
            return redirect()->route('2fa.verify');
        }

        return $next($request);
    }
}
