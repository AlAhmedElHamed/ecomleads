<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationPreferences extends Component
{
    public $preferences = [];
    public $channels = [];
    public $emailFrequency;
    
    protected $rules = [
        'preferences.*' => 'boolean',
        'channels.*' => 'boolean',
        'emailFrequency' => 'required|in:instant,daily,weekly,never'
    ];

    public function mount()
    {
        $user = Auth::user();
        $userPreferences = $user->notification_preferences ?? [];
        
        // Default notification types
        $this->preferences = array_merge([
            'lead_assigned' => true,
            'lead_status_changed' => true,
            'task_assigned' => true,
            'task_completed' => true,
            'task_due_soon' => true,
            'message_received' => true,
            'message_mentioned' => true,
            'team_updates' => true,
            'performance_reports' => true,
        ], $userPreferences['preferences'] ?? []);

        // Default notification channels
        $this->channels = array_merge([
            'email' => true,
            'database' => true,
            'slack' => false,
            'mobile_push' => false,
        ], $userPreferences['channels'] ?? []);

        $this->emailFrequency = $userPreferences['email_frequency'] ?? 'instant';
    }

    public function updatePreferences()
    {
        $this->validate();

        $user = Auth::user();
        
        $preferences = [
            'preferences' => $this->preferences,
            'channels' => $this->channels,
            'email_frequency' => $this->emailFrequency,
            'updated_at' => now()
        ];

        $user->update([
            'notification_preferences' => $preferences
        ]);

        // Update user's notification settings in external services if needed
        if ($this->channels['slack']) {
            $this->updateSlackPreferences($user);
        }

        if ($this->channels['mobile_push']) {
            $this->updatePushNotificationPreferences($user);
        }

        $this->dispatch('preferences-updated');
        session()->flash('message', __('Notification preferences updated successfully.'));
    }

    protected function updateSlackPreferences($user)
    {
        // Integration with Slack workspace settings
        if ($user->slack_connected) {
            // Update Slack notification settings
            // This would integrate with your Slack app
        }
    }

    protected function updatePushNotificationPreferences($user)
    {
        // Integration with mobile push notification service
        if ($user->push_token) {
            // Update push notification settings
            // This would integrate with your push notification service
        }
    }

    public function toggleChannel($channel)
    {
        $this->channels[$channel] = !$this->channels[$channel];

        if ($channel === 'email' && !$this->channels['email']) {
            $this->emailFrequency = 'never';
        }
    }

    public function toggleAllPreferences($value)
    {
        foreach ($this->preferences as $key => $_) {
            $this->preferences[$key] = $value;
        }
    }

    public function getNotificationTypesProperty()
    {
        return [
            'lead_assigned' => __('New lead assignments'),
            'lead_status_changed' => __('Lead status changes'),
            'task_assigned' => __('Task assignments'),
            'task_completed' => __('Task completions'),
            'task_due_soon' => __('Task due date reminders'),
            'message_received' => __('New messages'),
            'message_mentioned' => __('Message mentions'),
            'team_updates' => __('Team updates'),
            'performance_reports' => __('Performance reports'),
        ];
    }

    public function getChannelTypesProperty()
    {
        return [
            'email' => [
                'label' => __('Email'),
                'description' => __('Receive notifications via email'),
                'icon' => 'mail'
            ],
            'database' => [
                'label' => __('In-app'),
                'description' => __('Receive notifications within the application'),
                'icon' => 'bell'
            ],
            'slack' => [
                'label' => __('Slack'),
                'description' => __('Receive notifications in Slack'),
                'icon' => 'chat-alt'
            ],
            'mobile_push' => [
                'label' => __('Mobile Push'),
                'description' => __('Receive push notifications on your mobile device'),
                'icon' => 'device-mobile'
            ],
        ];
    }

    public function getEmailFrequenciesProperty()
    {
        return [
            'instant' => __('Send immediately'),
            'daily' => __('Daily digest'),
            'weekly' => __('Weekly summary'),
            'never' => __('Never'),
        ];
    }

    public function render()
    {
        return view('livewire.user.notification-preferences');
    }
}
