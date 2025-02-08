<?php

namespace App\Livewire\SocialAccounts;

use App\Models\SocialAccount;
use App\Services\SocialMedia\SocialCampaignService;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class ManageSocialAccounts extends Component
{
    use WithPagination;

    public $showConnectModal = false;
    public $selectedPlatform = null;
    public $showDisconnectModal = false;
    public $selectedAccount = null;
    public $syncStatus = [];

    protected $listeners = ['accountConnected' => 'handleAccountConnection'];

    public function mount()
    {
        $this->syncStatus = collect(Auth::user()->socialAccounts)
            ->pluck('status', 'id')
            ->toArray();
    }

    public function getAvailablePlatformsProperty()
    {
        return [
            'facebook' => [
                'name' => 'Facebook',
                'icon' => 'fab fa-facebook',
                'description' => 'Connect your Facebook Business account to manage ads and leads.'
            ],
            'google' => [
                'name' => 'Google',
                'icon' => 'fab fa-google',
                'description' => 'Connect your Google Ads account to manage campaigns and leads.'
            ],
            'linkedin' => [
                'name' => 'LinkedIn',
                'icon' => 'fab fa-linkedin',
                'description' => 'Connect your LinkedIn account to manage sponsored content and lead forms.'
            ]
        ];
    }

    public function initiateConnection($platform)
    {
        $this->selectedPlatform = $platform;
        $this->showConnectModal = true;
    }

    public function connect()
    {
        if (!$this->selectedPlatform) {
            return;
        }

        try {
            return Socialite::driver($this->selectedPlatform)
                ->scopes($this->getPlatformScopes($this->selectedPlatform))
                ->redirect();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to connect to ' . $this->availablePlatforms[$this->selectedPlatform]['name']);
        }
    }

    public function handleAccountConnection($token)
    {
        try {
            $socialUser = Socialite::driver($this->selectedPlatform)->userFromToken($token);
            
            $account = SocialAccount::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'platform' => $this->selectedPlatform,
                    'platform_id' => $socialUser->getId(),
                ],
                [
                    'access_token' => $token,
                    'refresh_token' => $socialUser->refreshToken,
                    'token_expires_at' => $socialUser->expiresIn ? now()->addSeconds($socialUser->expiresIn) : null,
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'avatar' => $socialUser->getAvatar(),
                    'status' => true,
                    'metadata' => [
                        'nickname' => $socialUser->getNickname(),
                        'avatar_original' => $socialUser->avatar_original ?? null,
                    ]
                ]
            );

            // Sync ad accounts
            app(SocialCampaignService::class)->syncAdAccounts($account);

            session()->flash('success', 'Successfully connected to ' . $this->availablePlatforms[$this->selectedPlatform]['name']);
            $this->showConnectModal = false;
            $this->selectedPlatform = null;

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to connect account: ' . $e->getMessage());
        }
    }

    public function confirmDisconnect(SocialAccount $account)
    {
        $this->selectedAccount = $account;
        $this->showDisconnectModal = true;
    }

    public function disconnect()
    {
        if (!$this->selectedAccount) {
            return;
        }

        try {
            // Check for active campaigns
            if ($this->selectedAccount->adAccounts()->whereHas('campaigns', function ($query) {
                $query->where('status', 'active');
            })->exists()) {
                session()->flash('error', 'Cannot disconnect account with active campaigns. Please pause or delete them first.');
                return;
            }

            $this->selectedAccount->update(['status' => false]);
            $this->selectedAccount->delete();

            session()->flash('success', 'Account disconnected successfully.');
            $this->showDisconnectModal = false;
            $this->selectedAccount = null;

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to disconnect account: ' . $e->getMessage());
        }
    }

    public function validateAccount(SocialAccount $account)
    {
        try {
            $isValid = app(SocialCampaignService::class)->validateAccount($account);
            
            if (!$isValid) {
                $account->update(['status' => false]);
                session()->flash('error', 'Account validation failed. Please reconnect the account.');
                return;
            }

            $account->update(['status' => true]);
            session()->flash('success', 'Account validated successfully.');

        } catch (\Exception $e) {
            session()->flash('error', 'Account validation failed: ' . $e->getMessage());
        }

        $this->syncStatus[$account->id] = $account->status;
    }

    protected function getPlatformScopes($platform)
    {
        return match($platform) {
            'facebook' => ['email', 'ads_management', 'leads_retrieval', 'pages_show_list', 'pages_read_engagement'],
            'google' => ['email', 'profile', 'https://www.googleapis.com/auth/adwords'],
            'linkedin' => ['r_emailaddress', 'r_liteprofile', 'w_member_social', 'rw_ads'],
            default => []
        };
    }

    public function render()
    {
        $accounts = Auth::user()
            ->socialAccounts()
            ->with(['adAccounts', 'adAccounts.campaigns'])
            ->paginate(10);

        return view('livewire.social-accounts.manage-social-accounts', [
            'accounts' => $accounts
        ]);
    }
}
