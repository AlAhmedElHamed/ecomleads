<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\Team;
use App\Models\SocialAccount;
use Illuminate\Support\Facades\Auth;

class SocialMediaIntegrations extends Component
{
    public Team $team;
    public $connectedAccounts = [];
    public $platforms = [
        'facebook' => [
            'name' => 'Facebook',
            'icon' => 'facebook',
            'description' => 'Connect your Facebook Business Manager to manage ads and leads.',
        ],
        'instagram' => [
            'name' => 'Instagram',
            'icon' => 'instagram',
            'description' => 'Connect your Instagram Business Account to manage ads and leads.',
        ],
        'linkedin' => [
            'name' => 'LinkedIn',
            'icon' => 'linkedin',
            'description' => 'Connect your LinkedIn Company Page to manage ads and leads.',
        ],
        'tiktok' => [
            'name' => 'TikTok',
            'icon' => 'tiktok',
            'description' => 'Connect your TikTok Business Account to manage ads and leads.',
        ],
    ];

    public function mount()
    {
        $this->team = Auth::user()->currentTeam;

        if (!Auth::user()->hasRole('team-owner')) {
            abort(403);
        }

        // Add a test account for debugging
        $this->connectedAccounts['facebook'] = [
            'id' => 1,
            'name' => 'Test Account',
            'email' => 'test@example.com',
            'status' => 'active'
        ];
    }

    protected function loadConnectedAccounts()
    {
        $accounts = $this->team->socialAccounts()->get();
        foreach ($accounts as $account) {
            $this->connectedAccounts[$account->platform] = [
                'id' => $account->id,
                'name' => $account->name,
                'email' => $account->email,
                'status' => $account->status
            ];
        }
    }

    public function disconnectPlatform($platform)
    {
        if (!array_key_exists($platform, $this->connectedAccounts)) {
            $this->addError('platform', 'Platform not connected.');
            return;
        }

        try {
            $this->team->socialAccounts()->where('platform', $platform)->delete();
            unset($this->connectedAccounts[$platform]);
            session()->flash('success', ucfirst($platform) . ' account disconnected successfully.');
        } catch (\Exception $e) {
            $this->addError('platform', 'Failed to disconnect platform: ' . $e->getMessage());
        }
    }

    public function connectPlatform($platform)
    {
        // Validate platform
        if (!array_key_exists($platform, $this->platforms)) {
            $this->addError('platform', 'Invalid platform selected.');
            return;
        }

        // Store the platform in session for OAuth callback
        session(['connecting_platform' => $platform]);
        session(['team_id' => $this->team->id]);

        // Redirect to OAuth page based on platform
        return redirect()->route('auth.social.redirect', ['platform' => $platform]);
    }

    public function render()
    {
        return view('livewire.team.social-media-integrations')->layout('layouts.app');
    }
}
