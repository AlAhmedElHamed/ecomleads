<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;

class SystemConfiguration extends Component
{
    use WithFileUploads;

    public array $settings = [];
    public array $defaultSettings = [];
    public $logo;
    public $favicon;
    public string $activeTab = 'general';
    public bool $maintenanceMode = false;
    public array $environmentVariables = [];
    public array $cacheStats = [];
    public array $queueStats = [];

    protected $listeners = [
        'settingUpdated' => '$refresh',
        'configurationSaved' => 'handleConfigurationSaved',
    ];

    public function rules()
    {
        return [
            'settings.app_name' => 'required|string|max:255',
            'settings.app_url' => 'required|url',
            'settings.company_name' => 'required|string|max:255',
            'settings.company_address' => 'nullable|string|max:1000',
            'settings.support_email' => 'required|email',
            'settings.timezone' => 'required|string',
            'settings.date_format' => 'required|string',
            'settings.currency' => 'required|string|size:3',
            'settings.default_language' => 'required|string|size:2',
            
            // Mail Configuration
            'settings.mail_driver' => 'required|string',
            'settings.mail_host' => 'required|string',
            'settings.mail_port' => 'required|integer',
            'settings.mail_username' => 'required|string',
            'settings.mail_password' => 'required|string',
            'settings.mail_encryption' => 'required|string',
            'settings.mail_from_address' => 'required|email',
            'settings.mail_from_name' => 'required|string',

            // Social Login
            'settings.facebook_client_id' => 'nullable|string',
            'settings.facebook_client_secret' => 'nullable|string',
            'settings.google_client_id' => 'nullable|string',
            'settings.google_client_secret' => 'nullable|string',

            // API Configuration
            'settings.api_debug' => 'boolean',
            'settings.api_timeout' => 'integer|min:0',
            'settings.api_pagination_limit' => 'integer|min:1|max:100',

            // Cache Configuration
            'settings.cache_driver' => 'required|string',
            'settings.cache_prefix' => 'required|string',
            'settings.cache_ttl' => 'required|integer|min:0',

            // Queue Configuration
            'settings.queue_connection' => 'required|string',
            'settings.queue_failed_driver' => 'required|string',
            'settings.queue_retry_after' => 'required|integer|min:0',

            // Security Settings
            'settings.session_lifetime' => 'required|integer|min:1',
            'settings.password_timeout' => 'required|integer|min:0',
            'settings.throttle_attempts' => 'required|integer|min:1',
            'settings.throttle_decay_minutes' => 'required|integer|min:1',
            'settings.two_factor_enabled' => 'boolean',
            'settings.require_password_confirmation' => 'boolean',
            'settings.password_history_count' => 'integer|min:0',
            'settings.password_expires_days' => 'integer|min:0',
        ];
    }

    public function mount()
    {
        $this->loadSettings();
        $this->loadEnvironmentVariables();
        $this->checkMaintenanceMode();
        $this->loadCacheStats();
        $this->loadQueueStats();
    }

    protected function loadSettings()
    {
        $this->defaultSettings = config('settings.defaults');
        $this->settings = Setting::getAllSettings();

        // Merge with defaults
        $this->settings = array_merge($this->defaultSettings, $this->settings);
    }

    protected function loadEnvironmentVariables()
    {
        $envFile = base_path('.env');
        if (file_exists($envFile)) {
            $envContents = file_get_contents($envFile);
            $lines = explode("\n", $envContents);
            
            foreach ($lines as $line) {
                if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                    [$key, $value] = explode('=', $line, 2);
                    $this->environmentVariables[trim($key)] = trim($value);
                }
            }
        }
    }

    protected function checkMaintenanceMode()
    {
        $this->maintenanceMode = app()->isDownForMaintenance();
    }

    protected function loadCacheStats()
    {
        $this->cacheStats = [
            'driver' => config('cache.default'),
            'stores' => config('cache.stores'),
            'prefix' => config('cache.prefix'),
            'hit_rate' => Cache::get('cache_hit_rate', 0),
            'size' => Cache::get('cache_size', 0),
        ];
    }

    protected function loadQueueStats()
    {
        $this->queueStats = [
            'connection' => config('queue.default'),
            'failed_driver' => config('queue.failed.driver'),
            'jobs_count' => Cache::get('queue_jobs_count', 0),
            'failed_jobs_count' => Cache::get('queue_failed_jobs_count', 0),
        ];
    }

    public function saveSettings()
    {
        $this->validate();

        try {
            // Handle file uploads
            if ($this->logo) {
                $logoPath = $this->logo->store('public/system');
                $this->settings['app_logo'] = Storage::url($logoPath);
            }

            if ($this->favicon) {
                $faviconPath = $this->favicon->store('public/system');
                $this->settings['app_favicon'] = Storage::url($faviconPath);
            }

            // Save settings
            foreach ($this->settings as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }

            // Clear config cache
            Artisan::call('config:clear');
            Cache::tags(['settings'])->flush();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Settings saved successfully.'),
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error saving settings: ') . $e->getMessage(),
            ]);
        }
    }

    public function toggleMaintenanceMode()
    {
        try {
            if ($this->maintenanceMode) {
                Artisan::call('up');
                $this->maintenanceMode = false;
                $message = __('Application is now live.');
            } else {
                Artisan::call('down', [
                    '--render' => 'errors.maintenance',
                    '--secret' => 'maintenance-' . md5(uniqid()),
                ]);
                $this->maintenanceMode = true;
                $message = __('Application is now in maintenance mode.');
            }

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => $message,
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error toggling maintenance mode: ') . $e->getMessage(),
            ]);
        }
    }

    public function clearCache($type = 'all')
    {
        try {
            switch ($type) {
                case 'config':
                    Artisan::call('config:clear');
                    break;
                case 'cache':
                    Artisan::call('cache:clear');
                    break;
                case 'view':
                    Artisan::call('view:clear');
                    break;
                case 'route':
                    Artisan::call('route:clear');
                    break;
                case 'compiled':
                    Artisan::call('clear-compiled');
                    break;
                case 'all':
                    Artisan::call('optimize:clear');
                    break;
            }

            $this->loadCacheStats();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Cache cleared successfully.'),
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error clearing cache: ') . $e->getMessage(),
            ]);
        }
    }

    public function optimizeSystem()
    {
        try {
            Artisan::call('optimize');
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('System optimized successfully.'),
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error optimizing system: ') . $e->getMessage(),
            ]);
        }
    }

    public function updateEnvironmentVariable($key, $value)
    {
        try {
            $path = base_path('.env');
            $content = file_get_contents($path);

            // Update existing variable
            if (strpos($content, $key . '=') !== false) {
                $content = preg_replace(
                    "/^{$key}=.*/m",
                    "{$key}=" . $value,
                    $content
                );
            }
            // Add new variable
            else {
                $content .= "\n{$key}=" . $value;
            }

            file_put_contents($path, $content);

            $this->environmentVariables[$key] = $value;
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Environment variable updated successfully.'),
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Error updating environment variable: ') . $e->getMessage(),
            ]);
        }
    }

    public function render()
    {
        return view('livewire.admin.system-configuration', [
            'timezones' => \DateTimeZone::listIdentifiers(),
            'languages' => config('languages'),
            'currencies' => config('currencies'),
        ]);
    }
}
