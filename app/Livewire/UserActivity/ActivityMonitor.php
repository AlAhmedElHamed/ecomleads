<?php

namespace App\Livewire\UserActivity;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivityMonitor extends Component
{
    use WithPagination;

    public $search = '';
    public $type = '';
    public $dateRange = '';
    public $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''],
        'type' => ['except' => ''],
        'dateRange' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public function mount()
    {
        if (!Auth::user()->hasPermissionTo('view activity logs')) {
            abort(403);
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $activities = Activity::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('description', 'like', '%' . $this->search . '%')
                        ->orWhere('causer_type', 'like', '%' . $this->search . '%')
                        ->orWhere('subject_type', 'like', '%' . $this->search . '%')
                        ->orWhere('properties', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->type, function ($query) {
                $query->where('log_name', $this->type);
            })
            ->when($this->dateRange, function ($query) {
                $dates = explode(' to ', $this->dateRange);
                if (count($dates) === 2) {
                    $query->whereBetween('created_at', $dates);
                }
            })
            ->latest()
            ->paginate($this->perPage);

        $types = Activity::distinct('log_name')->pluck('log_name');

        return view('livewire.user-activity.activity-monitor', [
            'activities' => $activities,
            'types' => $types
        ]);
    }

    public function clearFilters()
    {
        $this->reset(['search', 'type', 'dateRange']);
        $this->resetPage();
    }
}
