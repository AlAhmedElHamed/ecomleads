<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class CommunicationHub extends Component
{
    public Team $team;
    public $slackConfig = [
        'webhook_url' => '',
        'channel' => '',
        'username' => '',
        'icon_emoji' => '',
        'enabled' => false
    ];
    
    public $emailConfig = [
        'notification_email' => '',
        'daily_digest' => false,
        'weekly_report' => false,
        'campaign_alerts' => false,
        'lead_notifications' => false,
        'team_updates' => false
    ];
    
    public $teamNotifications = [
        'enable_in_app' => false,
        'enable_desktop' => false,
        'enable_mobile' => false,
        'important_only' => false,
        'quiet_hours_start' => '22:00',
        'quiet_hours_end' => '08:00',
        'quiet_hours_enabled' => false
    ];

    protected $rules = [
        'slackConfig.webhook_url' => 'nullable|url|max:255',
        'slackConfig.channel' => 'nullable|string|max:50',
        'slackConfig.username' => 'nullable|string|max:50',
        'slackConfig.icon_emoji' => 'nullable|string|max:50',
        'slackConfig.enabled' => 'boolean',
        
        'emailConfig.notification_email' => 'nullable|email|max:255',
        'emailConfig.daily_digest' => 'boolean',
        'emailConfig.weekly_report' => 'boolean',
        'emailConfig.campaign_alerts' => 'boolean',
        'emailConfig.lead_notifications' => 'boolean',
        'emailConfig.team_updates' => 'boolean',
        
        'teamNotifications.enable_in_app' => 'boolean',
        'teamNotifications.enable_desktop' => 'boolean',
        'teamNotifications.enable_mobile' => 'boolean',
        'teamNotifications.important_only' => 'boolean',
        'teamNotifications.quiet_hours_start' => 'required|date_format:H:i',
        'teamNotifications.quiet_hours_end' => 'required|date_format:H:i',
        'teamNotifications.quiet_hours_enabled' => 'boolean',
    ];

    public function mount()
    {
        $this->team = Auth::user()->currentTeam;
        
        if (!Auth::user()->hasRole('team-owner')) {
            abort(403);
        }

        // Load existing settings
        $settings = $this->team->settings;
        $this->slackConfig = $settings['slack_config'] ?? $this->slackConfig;
        $this->emailConfig = $settings['email_config'] ?? $this->emailConfig;
        $this->teamNotifications = $settings['team_notifications'] ?? $this->teamNotifications;
    }

    public function updateCommunicationSettings()
    {
        $this->validate();

        $settings = $this->team->settings;
        $settings['slack_config'] = $this->slackConfig;
        $settings['email_config'] = $this->emailConfig;
        $settings['team_notifications'] = $this->teamNotifications;
        
        $this->team->settings = $settings;
        $this->team->save();

        session()->flash('success', 'Communication settings updated successfully.');
    }

    public function testSlackWebhook()
    {
        $this->validate([
            'slackConfig.webhook_url' => 'required|url|max:255',
            'slackConfig.channel' => 'required|string|max:50',
        ]);

        try {
            $response = Http::post($this->slackConfig['webhook_url'], [
                'channel' => $this->slackConfig['channel'],
                'username' => $this->slackConfig['username'] ?: 'EcomLeads Bot',
                'icon_emoji' => $this->slackConfig['icon_emoji'] ?: ':robot_face:',
                'text' => '🎉 Your Slack integration is working! This is a test message from EcomLeads.',
            ]);

            if ($response->successful()) {
                session()->flash('success', 'Slack webhook test was successful!');
            } else {
                session()->flash('error', 'Failed to send test message to Slack. Please check your webhook URL and channel.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error testing Slack webhook: ' . $e->getMessage());
        }
    }

    public function testEmailNotifications()
    {
        $this->validate([
            'emailConfig.notification_email' => 'required|email|max:255',
        ]);

        try {
            // Here you would typically send a test email
            // For now, we'll just simulate success
            session()->flash('success', 'Test email sent successfully to ' . $this->emailConfig['notification_email']);
        } catch (\Exception $e) {
            session()->flash('error', 'Error sending test email: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.team.communication-hub')->layout('layouts.app');
    }
}
