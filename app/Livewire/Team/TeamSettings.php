<?php

namespace App\Livewire\Team;

use App\Models\Team;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TeamSettings extends Component
{
    use WithFileUploads;

    public Team $team;
    public $name;
    public $description;
    public $logo;
    public $settings = [];
    public $showDeleteModal = false;

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('teams')->ignore($this->team->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'max:1024'],
            'settings.notification_preferences' => ['array'],
            'settings.notification_preferences.*' => ['string', 'in:email,slack,none'],
            'settings.default_campaign_settings' => ['array'],
            'settings.default_campaign_settings.budget_warning_threshold' => ['numeric', 'min:0'],
            'settings.default_campaign_settings.auto_pause_threshold' => ['numeric', 'min:0'],
            'settings.lead_assignment' => ['array'],
            'settings.lead_assignment.mode' => ['string', 'in:round_robin,load_balanced,manual'],
            'settings.lead_assignment.auto_assign' => ['boolean'],
            'settings.working_hours' => ['array'],
            'settings.working_hours.*.day' => ['required', 'integer', 'between:0,6'],
            'settings.working_hours.*.start' => ['required', 'date_format:H:i'],
            'settings.working_hours.*.end' => ['required', 'date_format:H:i'],
            'settings.integrations' => ['array'],
            'settings.integrations.slack_webhook' => ['nullable', 'url'],
            'settings.integrations.crm_api_key' => ['nullable', 'string'],
            'settings.performance_metrics' => ['array'],
            'settings.performance_metrics.target_cpl' => ['numeric', 'min:0'],
            'settings.performance_metrics.target_conversion_rate' => ['numeric', 'between:0,100'],
        ];
    }

    public function mount(Team $team)
    {
        $this->authorize('manage-settings', $team);
        $this->team = $team;
        $this->name = $team->name;
        $this->description = $team->description;
        $this->settings = $team->settings;

        // Set default settings if not exists
        $this->settings = array_merge([
            'notification_preferences' => [
                'campaign_status' => 'email',
                'lead_assignment' => 'email',
                'budget_alerts' => 'email',
                'team_updates' => 'email',
            ],
            'default_campaign_settings' => [
                'budget_warning_threshold' => 80,
                'auto_pause_threshold' => 95,
            ],
            'lead_assignment' => [
                'mode' => 'round_robin',
                'auto_assign' => true,
            ],
            'working_hours' => [
                ['day' => 1, 'start' => '09:00', 'end' => '17:00'],
                ['day' => 2, 'start' => '09:00', 'end' => '17:00'],
                ['day' => 3, 'start' => '09:00', 'end' => '17:00'],
                ['day' => 4, 'start' => '09:00', 'end' => '17:00'],
                ['day' => 5, 'start' => '09:00', 'end' => '17:00'],
            ],
            'integrations' => [
                'slack_webhook' => null,
                'crm_api_key' => null,
            ],
            'performance_metrics' => [
                'target_cpl' => 5.00,
                'target_conversion_rate' => 20,
            ],
        ], $this->settings ?? []);
    }

    public function getNotificationOptions()
    {
        return [
            'email' => 'Email',
            'slack' => 'Slack',
            'none' => 'None',
        ];
    }

    public function getLeadAssignmentModes()
    {
        return [
            'round_robin' => 'Round Robin',
            'load_balanced' => 'Load Balanced',
            'manual' => 'Manual Assignment',
        ];
    }

    public function getDays()
    {
        return [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];
    }

    public function addWorkingHours()
    {
        $this->settings['working_hours'][] = [
            'day' => 1,
            'start' => '09:00',
            'end' => '17:00',
        ];
    }

    public function removeWorkingHours($index)
    {
        unset($this->settings['working_hours'][$index]);
        $this->settings['working_hours'] = array_values($this->settings['working_hours']);
    }

    public function save()
    {
        $this->validate();

        if ($this->logo) {
            $path = $this->logo->store('team-logos', 'public');
            if ($this->team->logo) {
                Storage::disk('public')->delete($this->team->logo);
            }
            $this->team->logo = $path;
        }

        $this->team->update([
            'name' => $this->name,
            'description' => $this->description,
            'settings' => $this->settings,
        ]);

        $this->dispatch('team-settings-updated');
        session()->flash('success', 'Team settings updated successfully.');
    }

    public function confirmDelete()
    {
        $this->showDeleteModal = true;
    }

    public function deleteTeam()
    {
        $this->authorize('delete', $this->team);

        if ($this->team->logo) {
            Storage::disk('public')->delete($this->team->logo);
        }

        $this->team->delete();

        redirect()->route('teams.index');
    }

    public function render()
    {
        return view('livewire.teams.team-settings');
    }
}
