<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Settings extends Component
{
    use WithFileUploads;

    #[Rule('nullable|image|max:1024')] // 1MB Max
    public $logo;

    #[Rule('required|string|max:100')]
    public $companyName = '';

    #[Rule('required|email')]
    public $supportEmail = '';

    #[Rule('required|url')]
    public $websiteUrl = '';

    #[Rule('required|string')]
    public $timeZone = '';

    #[Rule('required|string')]
    public $dateFormat = '';

    #[Rule('required|integer|min:10|max:100')]
    public $itemsPerPage = 25;

    #[Rule('required|boolean')]
    public $enableNotifications = true;

    #[Rule('required|string')]
    public $defaultCurrency = 'USD';

    #[Rule('required|array')]
    public $leadStatuses = [];

    #[Rule('required|array')]
    public $teamRoles = [];

    public $availableTimeZones;
    public $availableDateFormats;
    public $availableCurrencies;

    public function mount()
    {
        $this->loadSettings();
        $this->availableTimeZones = $this->getAvailableTimeZones();
        $this->availableDateFormats = $this->getAvailableDateFormats();
        $this->availableCurrencies = $this->getAvailableCurrencies();
    }

    public function loadSettings()
    {
        $settings = Cache::remember('app_settings', 3600, function () {
            return [
                'company_name' => config('app.name'),
                'support_email' => config('mail.from.address'),
                'website_url' => config('app.url'),
                'time_zone' => config('app.timezone'),
                'date_format' => config('app.date_format', 'Y-m-d'),
                'items_per_page' => config('app.per_page', 25),
                'enable_notifications' => config('app.notifications', true),
                'default_currency' => config('app.currency', 'USD'),
                'lead_statuses' => config('app.lead_statuses', [
                    'new' => 'New',
                    'contacted' => 'Contacted',
                    'qualified' => 'Qualified',
                    'proposal' => 'Proposal',
                    'negotiation' => 'Negotiation',
                    'closed_won' => 'Closed Won',
                    'closed_lost' => 'Closed Lost',
                ]),
                'team_roles' => config('app.team_roles', [
                    'admin' => 'Administrator',
                    'manager' => 'Manager',
                    'agent' => 'Agent',
                    'viewer' => 'Viewer',
                ]),
            ];
        });

        foreach ($settings as $key => $value) {
            $this->{$this->toCamelCase($key)} = $value;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->logo) {
            $path = $this->logo->store('public/logos');
            $this->updateConfig('app.logo', Storage::url($path));
        }

        $this->updateConfig('app.name', $this->companyName);
        $this->updateConfig('mail.from.address', $this->supportEmail);
        $this->updateConfig('app.url', $this->websiteUrl);
        $this->updateConfig('app.timezone', $this->timeZone);
        $this->updateConfig('app.date_format', $this->dateFormat);
        $this->updateConfig('app.per_page', $this->itemsPerPage);
        $this->updateConfig('app.notifications', $this->enableNotifications);
        $this->updateConfig('app.currency', $this->defaultCurrency);
        $this->updateConfig('app.lead_statuses', $this->leadStatuses);
        $this->updateConfig('app.team_roles', $this->teamRoles);

        Cache::forget('app_settings');
        
        $this->dispatch('settings-saved');
    }

    public function addLeadStatus()
    {
        $this->leadStatuses[] = ['key' => '', 'value' => ''];
    }

    public function removeLeadStatus($index)
    {
        unset($this->leadStatuses[$index]);
        $this->leadStatuses = array_values($this->leadStatuses);
    }

    public function addTeamRole()
    {
        $this->teamRoles[] = ['key' => '', 'value' => ''];
    }

    public function removeTeamRole($index)
    {
        unset($this->teamRoles[$index]);
        $this->teamRoles = array_values($this->teamRoles);
    }

    private function updateConfig($key, $value)
    {
        // In a real application, you would update the .env file or database
        // For now, we'll just update the config in memory
        config([$key => $value]);
    }

    private function getAvailableTimeZones()
    {
        return \DateTimeZone::listIdentifiers();
    }

    private function getAvailableDateFormats()
    {
        return [
            'Y-m-d' => date('Y-m-d'),
            'd/m/Y' => date('d/m/Y'),
            'm/d/Y' => date('m/d/Y'),
            'Y-m-d H:i' => date('Y-m-d H:i'),
            'd/m/Y H:i' => date('d/m/Y H:i'),
            'm/d/Y H:i' => date('m/d/Y H:i'),
        ];
    }

    private function getAvailableCurrencies()
    {
        return [
            'USD' => 'US Dollar',
            'EUR' => 'Euro',
            'GBP' => 'British Pound',
            'JPY' => 'Japanese Yen',
            'AUD' => 'Australian Dollar',
            'CAD' => 'Canadian Dollar',
            // Add more currencies as needed
        ];
    }

    private function toCamelCase($string)
    {
        return lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $string))));
    }

    public function render()
    {
        return view('livewire.admin.settings.settings');
    }
}
