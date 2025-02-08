<?php

namespace App\Livewire\Team;

use App\Models\Team;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class TeamActivity extends Component
{
    use WithPagination;

    public Team $team;
    public $filter = 'all';
    public $search = '';
    public $perPage = 10;

    protected $queryString = [
        'filter' => ['except' => 'all'],
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function getFilterOptions()
    {
        return [
            'all' => 'All Activities',
            'campaigns' => 'Campaign Activities',
            'leads' => 'Lead Activities',
            'members' => 'Member Activities',
            'settings' => 'Setting Changes',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilter()
    {
        $this->resetPage();
    }

    public function getActivityDescription($activity)
    {
        $subject = class_basename($activity->subject_type);
        $event = $activity->event;
        $causer = $activity->causer ? $activity->causer->name : 'System';

        switch ($subject) {
            case 'Campaign':
                return $this->getCampaignActivityDescription($activity, $causer);
            case 'Lead':
                return $this->getLeadActivityDescription($activity, $causer);
            case 'TeamMember':
                return $this->getTeamMemberActivityDescription($activity, $causer);
            case 'TeamSettings':
                return $this->getTeamSettingsActivityDescription($activity, $causer);
            default:
                return ucfirst($causer) . " " . $event . " a " . $subject;
        }
    }

    protected function getCampaignActivityDescription($activity, $causer)
    {
        $campaignName = $activity->subject->name ?? 'Unknown Campaign';
        
        switch ($activity->event) {
            case 'created':
                return "{$causer} created campaign \"{$campaignName}\"";
            case 'updated':
                $changes = $this->getChangesDescription($activity->changes);
                return "{$causer} updated campaign \"{$campaignName}\" ({$changes})";
            case 'deleted':
                return "{$causer} deleted campaign \"{$campaignName}\"";
            case 'status_changed':
                $newStatus = $activity->properties['attributes']['status'] ?? 'unknown';
                return "{$causer} changed status of \"{$campaignName}\" to {$newStatus}";
            default:
                return "{$causer} {$activity->event} campaign \"{$campaignName}\"";
        }
    }

    protected function getLeadActivityDescription($activity, $causer)
    {
        $leadId = $activity->subject->id ?? 'Unknown';
        
        switch ($activity->event) {
            case 'created':
                return "{$causer} captured a new lead (ID: {$leadId})";
            case 'qualified':
                return "{$causer} qualified lead {$leadId}";
            case 'converted':
                return "{$causer} converted lead {$leadId}";
            case 'rejected':
                return "{$causer} rejected lead {$leadId}";
            default:
                return "{$causer} {$activity->event} lead {$leadId}";
        }
    }

    protected function getTeamMemberActivityDescription($activity, $causer)
    {
        $memberName = $activity->properties['attributes']['name'] ?? 'Unknown Member';
        
        switch ($activity->event) {
            case 'invited':
                return "{$causer} invited {$memberName} to the team";
            case 'joined':
                return "{$memberName} joined the team";
            case 'left':
                return "{$memberName} left the team";
            case 'role_updated':
                $newRole = $activity->properties['attributes']['role'] ?? 'unknown';
                return "{$causer} updated {$memberName}'s role to {$newRole}";
            default:
                return "{$causer} {$activity->event} member {$memberName}";
        }
    }

    protected function getTeamSettingsActivityDescription($activity, $causer)
    {
        switch ($activity->event) {
            case 'settings_updated':
                $changes = $this->getChangesDescription($activity->changes);
                return "{$causer} updated team settings ({$changes})";
            default:
                return "{$causer} {$activity->event} team settings";
        }
    }

    protected function getChangesDescription($changes)
    {
        if (!isset($changes['attributes']) || !isset($changes['old'])) {
            return 'no details available';
        }

        $descriptions = [];
        foreach ($changes['attributes'] as $key => $newValue) {
            $oldValue = $changes['old'][$key] ?? null;
            if ($oldValue !== $newValue) {
                $descriptions[] = "{$key} changed from '{$oldValue}' to '{$newValue}'";
            }
        }

        return implode(', ', $descriptions);
    }

    public function render()
    {
        $query = Activity::query()
            ->where('team_id', $this->team->id)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('description', 'like', "%{$this->search}%")
                        ->orWhere('properties', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filter !== 'all', function ($query) {
                $query->where('subject_type', 'like', "%{$this->filter}%");
            })
            ->latest();

        return view('livewire.teams.team-activity', [
            'activities' => $query->paginate($this->perPage),
        ]);
    }
}
