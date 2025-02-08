<?php

namespace App\Http\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;

class SecuritySettings extends Component
{
    public $activeTab = 'general';
    public $settings = [];
    public $passwordPolicy = [];
    public $securityHeaders = [];
    public $corsSettings = [];
    public $apiKeys = [];
    public $showApiKeyModal = false;
    public $editingApiKey = false;
    public $state = [
        'name' => '',
        'expires_at' => null,
        'permissions' => [],
    ];

    protected $rules = [
        'settings.session_lifetime' => 'required|integer|min:1',
        'settings.session_secure' => 'boolean',
        'settings.session_http_only' => 'boolean',
        'settings.session_same_site' => 'required|in:lax,strict,none',

        'passwordPolicy.min_length' => 'required|integer|min:8',
        'passwordPolicy.require_uppercase' => 'boolean',
        'passwordPolicy.require_numeric' => 'boolean',
        'passwordPolicy.require_special_char' => 'boolean',
        'passwordPolicy.password_history' => 'required|integer|min:0',
        'passwordPolicy.password_expiry_days' => 'required|integer|min:0',

        'securityHeaders.x_frame_options' => 'required|in:DENY,SAMEORIGIN,ALLOW-FROM',
        'securityHeaders.x_content_type_options' => 'required|in:nosniff',
        'securityHeaders.x_xss_protection' => 'required|in:0,1,1; mode=block',
        'securityHeaders.referrer_policy' => 'required',
        'securityHeaders.content_security_policy' => 'nullable|string',

        'corsSettings.allowed_origins' => 'array',
        'corsSettings.allowed_origins.*' => 'string|url',
        'corsSettings.max_age' => 'required|integer|min:0',
        'corsSettings.supports_credentials' => 'boolean',
    ];

    public function mount()
    {
        $this->loadSettings();
    }

    public function loadSettings()
    {
        // Load General Settings
        $this->settings = [
            'session_lifetime' => (int) Setting::get('session_lifetime', 120),
            'session_secure' => (bool) Setting::get('session_secure', true),
            'session_http_only' => (bool) Setting::get('session_http_only', true),
            'session_same_site' => Setting::get('session_same_site', 'lax'),
        ];

        // Load Password Policy
        $this->passwordPolicy = [
            'min_length' => (int) Setting::get('password_min_length', 8),
            'require_uppercase' => (bool) Setting::get('password_require_uppercase', true),
            'require_numeric' => (bool) Setting::get('password_require_numeric', true),
            'require_special_char' => (bool) Setting::get('password_require_special_char', true),
            'password_history' => (int) Setting::get('password_history', 3),
            'password_expiry_days' => (int) Setting::get('password_expiry_days', 90),
        ];

        // Load Security Headers
        $this->securityHeaders = [
            'x_frame_options' => Setting::get('security_x_frame_options', 'DENY'),
            'x_content_type_options' => Setting::get('security_x_content_type_options', 'nosniff'),
            'x_xss_protection' => Setting::get('security_x_xss_protection', '1; mode=block'),
            'referrer_policy' => Setting::get('security_referrer_policy', 'strict-origin-when-cross-origin'),
            'content_security_policy' => Setting::get('security_content_security_policy', "default-src 'self'; script-src 'self' 'unsafe-inline';"),
        ];

        // Load CORS Settings
        $this->corsSettings = [
            'allowed_origins' => Setting::get('cors_allowed_origins', []),
            'max_age' => (int) Setting::get('cors_max_age', 7200),
            'supports_credentials' => (bool) Setting::get('cors_supports_credentials', false),
        ];

        // Load API Keys
        $this->loadApiKeys();
    }

    public function loadApiKeys()
    {
        $this->apiKeys = \App\Models\ApiKey::latest()->get();
    }

    public function addOrigin()
    {
        $this->corsSettings['allowed_origins'][] = '';
    }

    public function removeOrigin($index)
    {
        unset($this->corsSettings['allowed_origins'][$index]);
        $this->corsSettings['allowed_origins'] = array_values($this->corsSettings['allowed_origins']);
    }

    public function createApiKey()
    {
        $this->resetApiKeyState();
        $this->editingApiKey = false;
        $this->showApiKeyModal = true;
    }

    public function editApiKey($id)
    {
        $apiKey = \App\Models\ApiKey::findOrFail($id);
        $this->state = [
            'id' => $apiKey->id,
            'name' => $apiKey->name,
            'expires_at' => $apiKey->expires_at?->format('Y-m-d'),
            'permissions' => $apiKey->permissions ?? [],
        ];
        $this->editingApiKey = true;
        $this->showApiKeyModal = true;
    }

    public function saveApiKey()
    {
        $this->validate([
            'state.name' => 'required|string|max:255',
            'state.expires_at' => 'nullable|date|after:today',
            'state.permissions' => 'array',
        ]);

        if ($this->editingApiKey) {
            $apiKey = \App\Models\ApiKey::findOrFail($this->state['id']);
            $apiKey->update([
                'name' => $this->state['name'],
                'expires_at' => $this->state['expires_at'],
                'permissions' => $this->state['permissions'],
            ]);
        } else {
            \App\Models\ApiKey::create([
                'name' => $this->state['name'],
                'key' => \Str::random(64),
                'expires_at' => $this->state['expires_at'],
                'permissions' => $this->state['permissions'],
            ]);
        }

        $this->showApiKeyModal = false;
        $this->loadApiKeys();
        $this->resetApiKeyState();
    }

    public function deleteApiKey($id)
    {
        \App\Models\ApiKey::findOrFail($id)->delete();
        $this->loadApiKeys();
    }

    private function resetApiKeyState()
    {
        $this->state = [
            'name' => '',
            'expires_at' => null,
            'permissions' => [],
        ];
    }

    public function saveSettings()
    {
        $this->validate();

        // Save General Settings
        foreach ($this->settings as $key => $value) {
            Setting::set($key, $value);
        }

        // Save Password Policy
        foreach ($this->passwordPolicy as $key => $value) {
            Setting::set('password_' . $key, $value);
        }

        // Save Security Headers
        foreach ($this->securityHeaders as $key => $value) {
            Setting::set('security_' . $key, $value);
        }

        // Save CORS Settings
        foreach ($this->corsSettings as $key => $value) {
            Setting::set('cors_' . $key, $value);
        }

        $this->dispatch('settings-saved');
    }

    public function render()
    {
        return view('livewire.admin.security-settings');
    }
}
