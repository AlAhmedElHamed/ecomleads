<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Settings extends Component
{
    use AuthorizesRequests;

    public $settings = [
        'site_name' => '',
        'site_description' => '',
        'contact_email' => '',
        'support_phone' => '',
        'maintenance_mode' => false,
        'enable_registrations' => true,
        'default_role' => 'user',
        'session_lifetime' => 120,
        'password_expiry_days' => 90,
        'max_login_attempts' => 5,
    ];

    public function mount()
    {
        $this->settings = array_merge($this->settings, Cache::get('admin_settings', []));
    }

    public function save()
    {
        $this->validate([
            'settings.site_name' => 'required|string|max:255',
            'settings.site_description' => 'nullable|string|max:1000',
            'settings.contact_email' => 'required|email',
            'settings.support_phone' => 'nullable|string|max:20',
            'settings.maintenance_mode' => 'boolean',
            'settings.enable_registrations' => 'boolean',
            'settings.default_role' => 'required|string|in:user,editor,admin',
            'settings.session_lifetime' => 'required|integer|min:1|max:1440',
            'settings.password_expiry_days' => 'required|integer|min:0|max:365',
            'settings.max_login_attempts' => 'required|integer|min:1|max:10',
        ]);

        Cache::forever('admin_settings', $this->settings);

        $this->dispatch('settings-saved');
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}
