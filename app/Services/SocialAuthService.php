<?php

namespace App\Services;

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SocialAuthService
{
    protected $allowedProviders = [
        'facebook',
        'google',
        'linkedin'
    ];

    public function handleProviderCallback(string $provider)
    {
        if (!in_array($provider, $this->allowedProviders)) {
            throw new \InvalidArgumentException("Provider {$provider} is not supported.");
        }

        $socialUser = Socialite::driver($provider)->user();
        
        $user = User::where('email', $socialUser->getEmail())->first();

        if (!$user) {
            $user = $this->createUser($socialUser, $provider);
        }

        $this->updateSocialProfile($user, $socialUser, $provider);

        return $user;
    }

    protected function createUser($socialUser, $provider)
    {
        return User::create([
            'name' => $socialUser->getName(),
            'email' => $socialUser->getEmail(),
            'password' => Hash::make(Str::random(24)),
            'email_verified_at' => now(),
            'provider' => $provider,
            'provider_id' => $socialUser->getId(),
            'avatar' => $socialUser->getAvatar()
        ]);
    }

    protected function updateSocialProfile($user, $socialUser, $provider)
    {
        $user->socialProfiles()->updateOrCreate(
            ['provider' => $provider],
            [
                'provider_id' => $socialUser->getId(),
                'token' => $socialUser->token,
                'refresh_token' => $socialUser->refreshToken,
                'expires_at' => $socialUser->expiresIn ? now()->addSeconds($socialUser->expiresIn) : null,
                'avatar' => $socialUser->getAvatar(),
                'metadata' => [
                    'nickname' => $socialUser->getNickname(),
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'avatar_original' => $socialUser->avatar_original ?? null,
                ]
            ]
        );
    }

    public function getProviderClient($provider)
    {
        if (!in_array($provider, $this->allowedProviders)) {
            throw new \InvalidArgumentException("Provider {$provider} is not supported.");
        }

        return Socialite::driver($provider);
    }

    public function refreshToken($provider, $refreshToken)
    {
        $client = $this->getProviderClient($provider);
        
        if (method_exists($client, 'refreshToken')) {
            return $client->refreshToken($refreshToken);
        }

        throw new \RuntimeException("Token refresh not supported for {$provider}.");
    }
}
