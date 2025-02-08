<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Setting;
use App\Models\ApiKey;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class SecuritySettings extends Component
{
    use WithPagination;

    public array $settings = [];
    public array $passwordPolicy = [];
    public array $securityHeaders = [];
    public array $corsSettings = [];
    public array $rateLimits = [];
    public ?ApiKey $editingApiKey = null;
    public array $state = [];
    public string $activeTab = 'general';
    public bool $showApiKeyModal = false;
    public bool $showDeleteModal = false;

    protected $listeners = [
        'refreshApiKeys' => '$refresh',
        'securitySettingUpdated' => '$refresh',
    ];

    public function rules()
    {
        return [
            'settings.session_lifetime' => 'required|integer|min:1',
            'settings.session_secure' => 'boolean',
            'settings.session_http_only' => 'boolean',
            'settings.session_same_site' => 'required|string|in:lax,strict,none',
            
            'passwordPolicy.min_length' => 'required|integer|min:8',
            'passwordPolicy.require_uppercase' => 'boolean',
            'passwordPolicy.require_numeric' => 'boolean',
            'passwordPolicy.require_special_char' => 'boolean',
            'passwordPolicy.password_history' => 'required|integer|min:0',
            'passwordPolicy.password_expiry_days' => 'required|integer|min:0',
            
            'securityHeaders.x_frame_options' => 'required|string',
            'securityHeaders.x_content_type_options' => 'required|string',
            'securityHeaders.x_xss_protection' => 'required|string',
            'securityHeaders.referrer_policy' => 'required|string',
            'securityHeaders.content_security_policy' => 'nullable|string',
            
            'corsSettings.allowed_origins' => 'required|array',
            'corsSettings.allowed_methods' => 'required|array',
            'corsSettings.allowed_headers' => 'required|array',
            'corsSettings.exposed_headers' => 'nullable|array',
            'corsSettings.max_age' => 'required|integer',
            'corsSettings.supports_credentials' => 'boolean',
            
            'rateLimits.api_rate_limit' => 'required|integer|min:1',
            'rateLimits.api_rate_limit_window' => 'required|integer|min:1',
            'rateLimits.login_attempts' => 'required|integer|min:1',
            'rateLimits.login_lockout_time' => 'required|integer|min:1',
            'rateLimits.password_reset_limit' => 'required|integer|min:1',
            'rateLimits.password_reset_window' => 'required|integer|min:1',
        ];
    }

    public function mount()
    {
        $this->loadSettings();
        $this->loadPasswordPolicy();
        $this->loadSecurityHeaders();
        $this->loadCorsSettings();
        $this->loadRateLimits();
    }

    protected function loadSettings()
    {
        $this->settings = Setting::whereIn('key', [
            'session_lifetime',
            'session_secure',
            'session_http_only',
            'session_same_site',
        ])->pluck('value', 'key')->toArray();
    }

    protected function loadPasswordPolicy()
    {
        $this->passwordPolicy = Setting::whereIn('key', [
            'password_min_length',
            'password_require_uppercase',
            'password_require_numeric',
            'password_require_special_char',
            'password_history',
            'password_expiry_days',
        ])->pluck('value', 'key')->toArray();
    }

    protected function loadSecurityHeaders()
    {
        $this->securityHeaders = Setting::whereIn('key', [
            'x_frame_options',
            'x_content_type_options',
            'x_xss_protection',
            'referrer_policy',
            'content_security_policy',
        ])->pluck('value', 'key')->toArray();
    }

    protected function loadCorsSettings()
    {
        $settings = Setting::whereIn('key', [
            'cors_allowed_origins',
            'cors_allowed_methods',
            'cors_allowed_headers',
            'cors_exposed_headers',
            'cors_max_age',
            'cors_supports_credentials',
        ])->get();

        foreach ($settings as $setting) {
            $key = str_replace('cors_', '', $setting->key);
            $value = $setting->value;

            // Handle array values stored as JSON strings
            if (in_array($key, ['allowed_origins', 'allowed_methods', 'allowed_headers', 'exposed_headers'])) {
                $value = is_array($value) ? $value : json_decode($value, true);
            }

            $this->corsSettings[$key] = $value;
        }
    }

    protected function loadRateLimits()
    {
        $this->rateLimits = Setting::whereIn('key', [
            'api_rate_limit',
            'api_rate_limit_window',
            'login_attempts',
            'login_lockout_time',
            'password_reset_limit',
            'password_reset_window',
        ])->pluck('value', 'key')->toArray();
    }

    public function saveSettings()
    {
        $this->validate();

        try {
            // Save general settings
            foreach ($this->settings as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }

            // Save password policy
            foreach ($this->passwordPolicy as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => 'password_' . $key],
                    ['value' => $value]
                );
            }

            // Save security headers
            foreach ($this->securityHeaders as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }

            // Save CORS settings
            foreach ($this->corsSettings as $key => $value) {
                $value = is_array($value) ? json_encode($value) : $value;
                Setting::updateOrCreate(
                    ['key' => 'cors_' . $key],
                    ['value' => $value]
                );
            }

            // Save rate limits
            foreach ($this->rateLimits as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }

            // Clear config and cache
            Artisan::call('config:clear');
            Cache::tags(['settings'])->flush();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Security settings saved successfully.'),
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error saving security settings: ') . $e->getMessage(),
            ]);
        }
    }

    public function createApiKey()
    {
        $this->resetErrorBag();
        $this->editingApiKey = null;
        $this->state = [
            'name' => '',
            'expires_at' => now()->addYear(),
            'permissions' => [],
        ];
        $this->showApiKeyModal = true;
    }

    public function editApiKey(ApiKey $apiKey)
    {
        $this->editingApiKey = $apiKey;
        $this->state = $apiKey->only(['name', 'expires_at', 'permissions']);
        $this->showApiKeyModal = true;
    }

    public function saveApiKey()
    {
        $this->validate([
            'state.name' => 'required|string|max:255',
            'state.expires_at' => 'required|date|after:now',
            'state.permissions' => 'array',
        ]);

        try {
            if (!$this->editingApiKey) {
                $apiKey = ApiKey::create([
                    'name' => $this->state['name'],
                    'key' => 'ak_' . Str::random(32),
                    'secret' => Hash::make(Str::random(64)),
                    'expires_at' => $this->state['expires_at'],
                    'permissions' => $this->state['permissions'],
                ]);

                // Store the unhashed secret temporarily for display
                session()->flash('api_key_secret', $apiKey->secret);
            } else {
                $this->editingApiKey->update([
                    'name' => $this->state['name'],
                    'expires_at' => $this->state['expires_at'],
                    'permissions' => $this->state['permissions'],
                ]);
            }

            $this->showApiKeyModal = false;
            $this->editingApiKey = null;
            $this->state = [];

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('API key saved successfully.'),
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error saving API key: ') . $e->getMessage(),
            ]);
        }
    }

    public function deleteApiKey(ApiKey $apiKey)
    {
        try {
            $apiKey->delete();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('API key deleted successfully.'),
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error deleting API key: ') . $e->getMessage(),
            ]);
        }
    }

    public function render()
    {
        $apiKeys = ApiKey::query()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.security-settings', [
            'apiKeys' => $apiKeys,
        ]);
    }
}
