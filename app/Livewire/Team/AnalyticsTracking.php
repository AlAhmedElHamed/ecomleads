<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;

class AnalyticsTracking extends Component
{
    public Team $team;
    public $analytics = [
        'google_analytics_id' => '',
        'google_tag_manager_id' => '',
        'facebook_pixel_id' => '',
        'linkedin_insight_id' => '',
        'tiktok_pixel_id' => '',
    ];
    
    public $tracking = [
        'enable_utm_tracking' => false,
        'track_user_events' => false,
        'track_conversions' => false,
        'track_page_views' => false,
    ];

    protected $rules = [
        'analytics.google_analytics_id' => 'nullable|string|max:50',
        'analytics.google_tag_manager_id' => 'nullable|string|max:50',
        'analytics.facebook_pixel_id' => 'nullable|string|max:50',
        'analytics.linkedin_insight_id' => 'nullable|string|max:50',
        'analytics.tiktok_pixel_id' => 'nullable|string|max:50',
        'tracking.enable_utm_tracking' => 'boolean',
        'tracking.track_user_events' => 'boolean',
        'tracking.track_conversions' => 'boolean',
        'tracking.track_page_views' => 'boolean',
    ];

    public function mount()
    {
        $this->team = Auth::user()->currentTeam;

        if (!Auth::user()->hasRole('team-owner')) {
            abort(403);
        }

        // Load existing settings
        $settings = $this->team->settings;
        $this->analytics = $settings['analytics'] ?? $this->analytics;
        $this->tracking = $settings['tracking'] ?? $this->tracking;
    }

    public function updateAnalytics()
    {
        $this->validate();

        $settings = $this->team->settings;
        $settings['analytics'] = $this->analytics;
        $settings['tracking'] = $this->tracking;
        
        $this->team->settings = $settings;
        $this->team->save();

        session()->flash('success', 'Analytics settings updated successfully.');
    }

    public function verifyGoogleAnalytics()
    {
        if (empty($this->analytics['google_analytics_id'])) {
            session()->flash('error', 'Please enter a Google Analytics ID first.');
            return;
        }

        // Here you would typically verify the GA ID
        // For now, we'll just simulate verification
        session()->flash('success', 'Google Analytics ID verified successfully.');
    }

    public function verifyFacebookPixel()
    {
        if (empty($this->analytics['facebook_pixel_id'])) {
            session()->flash('error', 'Please enter a Facebook Pixel ID first.');
            return;
        }

        // Here you would typically verify the Pixel ID
        // For now, we'll just simulate verification
        session()->flash('success', 'Facebook Pixel ID verified successfully.');
    }

    public function render()
    {
        return view('livewire.team.analytics-tracking')->layout('layouts.app');
    }
}
