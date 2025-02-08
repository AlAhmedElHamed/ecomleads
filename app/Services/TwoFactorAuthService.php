<?php

namespace App\Services;

use App\Models\User;
use App\Models\TwoFactorAuth;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Cache;

class TwoFactorAuthService
{
    private Google2FA $google2fa;

    public function __construct(Google2FA $google2fa)
    {
        $this->google2fa = $google2fa;
    }

    public function enable(User $user, string $method = 'app'): array
    {
        $secret = $this->google2fa->generateSecretKey();
        
        $twoFactorAuth = TwoFactorAuth::updateOrCreate(
            ['user_id' => $user->id],
            [
                'secret' => $secret,
                'method' => $method,
                'recovery_codes' => [],
            ]
        );

        $qrCode = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        return [
            'secret' => $secret,
            'qr_code' => $qrCode,
            'recovery_codes' => $twoFactorAuth->generateRecoveryCodes(),
        ];
    }

    public function verify(User $user, string $code): bool
    {
        $twoFactorAuth = $user->twoFactorAuth;
        
        if (!$twoFactorAuth) {
            return false;
        }

        if ($twoFactorAuth->verifyCode($code)) {
            $this->setVerifiedSession($user);
            return true;
        }

        return false;
    }

    public function disable(User $user): bool
    {
        $twoFactorAuth = $user->twoFactorAuth;
        
        if (!$twoFactorAuth) {
            return false;
        }

        return $twoFactorAuth->delete();
    }

    public function confirm(User $user): bool
    {
        $twoFactorAuth = $user->twoFactorAuth;
        
        if (!$twoFactorAuth) {
            return false;
        }

        $twoFactorAuth->enabled_at = now();
        return $twoFactorAuth->save();
    }

    public function generateRecoveryCodes(User $user): ?array
    {
        $twoFactorAuth = $user->twoFactorAuth;
        
        if (!$twoFactorAuth) {
            return null;
        }

        return $twoFactorAuth->generateRecoveryCodes();
    }

    public function isEnabled(User $user): bool
    {
        $twoFactorAuth = $user->twoFactorAuth;
        return $twoFactorAuth ? $twoFactorAuth->isEnabled() : false;
    }

    private function setVerifiedSession(User $user): void
    {
        $key = '2fa_verified_' . $user->id;
        Cache::put($key, true, now()->addDay());
    }

    public function isVerified(User $user): bool
    {
        $key = '2fa_verified_' . $user->id;
        return Cache::get($key, false);
    }
}
