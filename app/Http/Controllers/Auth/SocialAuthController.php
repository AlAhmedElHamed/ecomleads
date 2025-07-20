<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use App\Models\Team;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected $platforms = [
        'facebook' => [
            'scopes' => ['ads_management', 'business_management', 'leads_retrieval'],
            'fields' => ['name', 'email', 'picture'],
        ],
        'instagram' => [
            'scopes' => ['business_management'],
            'fields' => ['username', 'account_type'],
        ],
        'linkedin' => [
            'scopes' => ['r_liteprofile', 'r_ads', 'r_ads_reporting', 'w_member_social'],
            'fields' => ['id', 'firstName', 'lastName', 'profilePicture'],
        ],
        'tiktok' => [
            'scopes' => ['user.info.basic', 'video.list', 'user.info.stats'],
            'fields' => ['open_id', 'union_id', 'avatar_url'],
        ],
    ];

    public function redirect($platform)
    {
        if (!array_key_exists($platform, $this->platforms)) {
            return redirect()->back()->with('error', 'Invalid platform.');
        }

        return Socialite::driver($platform)
            ->scopes($this->platforms[$platform]['scopes'])
            ->redirect();
    }

    public function callback($platform)
    {
        if (!array_key_exists($platform, $this->platforms)) {
            return redirect()->route('team.integrations')->with('error', 'Invalid platform.');
        }

        try {
            $socialUser = Socialite::driver($platform)->user();
            $teamId = session('team_id');
            $team = Team::findOrFail($teamId);

            // Create or update social account
            $socialAccount = SocialAccount::updateOrCreate(
                [
                    'platform' => $platform,
                    'platform_id' => $socialUser->getId(),
                    'team_id' => $teamId,
                ],
                [
                    'user_id' => auth()->id(),
                    'access_token' => $socialUser->token,
                    'refresh_token' => $socialUser->refreshToken,
                    'token_expires_at' => isset($socialUser->expiresIn) ? now()->addSeconds($socialUser->expiresIn) : null,
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'avatar' => $socialUser->getAvatar(),
                    'status' => 'active',
                    'metadata' => [
                        'nickname' => $socialUser->getNickname(),
                        'raw' => $socialUser->getRaw(),
                    ],
                ]
            );

            return redirect()->route('team.integrations')
                ->with('success', ucfirst($platform) . ' account connected successfully.');
        } catch (\Exception $e) {
            return redirect()->route('team.integrations')
                ->with('error', 'Failed to connect ' . ucfirst($platform) . ' account: ' . $e->getMessage());
        }
    }
}
