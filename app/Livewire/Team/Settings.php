<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;

class Settings extends Component
{
    use WithFileUploads;

    public $team;
    public $teamName;
    public $teamLogo;
    public $notifications = [
        'email_notifications' => false,
        'slack_notifications' => false,
        'campaign_alerts' => false,
        'budget_alerts' => false,
    ];
    public $integrations = [
        'slack_webhook' => '',
        'google_analytics' => '',
        'facebook_pixel' => '',
    ];

    protected $rules = [
        'teamName' => 'required|string|max:255',
        'teamLogo' => 'nullable|image|max:1024',
        'notifications.email_notifications' => 'boolean',
        'notifications.slack_notifications' => 'boolean',
        'notifications.campaign_alerts' => 'boolean',
        'notifications.budget_alerts' => 'boolean',
        'integrations.slack_webhook' => 'nullable|url',
        'integrations.google_analytics' => 'nullable|string',
        'integrations.facebook_pixel' => 'nullable|string',
    ];

    public function mount(Team $team)
    {
        if (!Auth::user()->can('manageTeamSettings', $team)) {
            abort(403);
        }

        $this->team = $team;
        $this->teamName = $team->name;
        $this->notifications = $team->settings['notifications'] ?? $this->notifications;
        $this->integrations = $team->settings['integrations'] ?? $this->integrations;
    }

    public function updateTeamProfile()
    {
        if (!Auth::user()->can('manageTeamSettings', $this->team)) {
            abort(403);
        }

        $this->validate([
            'teamName' => 'required|string|max:255',
            'teamLogo' => 'nullable|image|max:1024',
        ]);

        if ($this->teamLogo) {
            $logoPath = $this->teamLogo->store('team-logos', 'public');
            $this->team->logo_path = $logoPath;
        }

        $this->team->name = $this->teamName;
        $this->team->save();

        $this->dispatch('team-profile-updated');
    }

    public function updateNotificationSettings()
    {
        if (!Auth::user()->can('manageTeamSettings', $this->team)) {
            abort(403);
        }

        $this->validate([
            'notifications.email_notifications' => 'boolean',
            'notifications.slack_notifications' => 'boolean',
            'notifications.campaign_alerts' => 'boolean',
            'notifications.budget_alerts' => 'boolean',
        ]);

        $settings = $this->team->settings;
        $settings['notifications'] = $this->notifications;
        $this->team->settings = $settings;
        $this->team->save();

        $this->dispatch('notification-settings-updated');
    }

    public function updateIntegrations()
    {
        if (!Auth::user()->can('manageTeamSettings', $this->team)) {
            abort(403);
        }

        $this->validate([
            'integrations.slack_webhook' => 'nullable|url',
            'integrations.google_analytics' => 'nullable|string',
            'integrations.facebook_pixel' => 'nullable|string',
        ]);

        $settings = $this->team->settings;
        $settings['integrations'] = $this->integrations;
        $this->team->settings = $settings;
        $this->team->save();

        $this->dispatch('integrations-updated');
    }

    public function render()
    {
        return view('livewire.team.settings', [
            'team' => $this->team,
            'notifications' => $this->notifications,
            'integrations' => $this->integrations,
        ])->layout(\App\View\Components\AppLayout::class);
    }
}
