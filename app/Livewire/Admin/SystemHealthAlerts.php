<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SystemAlert;
use Illuminate\Support\Facades\Log;

class SystemHealthAlerts extends Component
{
    use WithPagination;

    public $search = '';
    public $filter = 'all';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'filter' => ['except' => 'all'],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc']
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function markAsRead($alertId)
    {
        try {
            $alert = SystemAlert::findOrFail($alertId);
            $alert->update(['read_at' => now()]);
            $this->dispatch('alert-updated');
        } catch (\Exception $e) {
            Log::error('Failed to mark alert as read', [
                'alert_id' => $alertId,
                'error' => $e->getMessage()
            ]);
            $this->dispatch('error', 'Failed to mark alert as read');
        }
    }

    public function markAllAsRead()
    {
        try {
            SystemAlert::whereNull('read_at')->update(['read_at' => now()]);
            $this->dispatch('alerts-updated');
        } catch (\Exception $e) {
            Log::error('Failed to mark all alerts as read', [
                'error' => $e->getMessage()
            ]);
            $this->dispatch('error', 'Failed to mark all alerts as read');
        }
    }

    public function deleteAlert($alertId)
    {
        try {
            $alert = SystemAlert::findOrFail($alertId);
            $alert->delete();
            $this->dispatch('alert-deleted');
        } catch (\Exception $e) {
            Log::error('Failed to delete alert', [
                'alert_id' => $alertId,
                'error' => $e->getMessage()
            ]);
            $this->dispatch('error', 'Failed to delete alert');
        }
    }

    public function render()
    {
        $alerts = SystemAlert::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('message', 'like', '%' . $this->search . '%')
                      ->orWhere('type', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filter !== 'all', function ($query) {
                if ($this->filter === 'unread') {
                    $query->whereNull('read_at');
                } elseif ($this->filter === 'read') {
                    $query->whereNotNull('read_at');
                } else {
                    $query->where('type', $this->filter);
                }
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.system-health-alerts', [
            'alerts' => $alerts
        ]);
    }
}
