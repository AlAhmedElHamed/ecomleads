<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class OfflineStatus extends Component
{
    public $isOffline = false;
    public $pendingActions = 0;
    public $showNotification = false;

    protected $listeners = [
        'checkOfflineStatus' => 'checkStatus',
        'updatePendingActions' => 'updatePendingCount'
    ];

    public function mount()
    {
        $this->checkStatus();
    }

    public function checkStatus()
    {
        // This will be handled by the JavaScript side
        $this->dispatch('check-offline-status');
    }

    public function updatePendingCount($count)
    {
        $this->pendingActions = $count;
        $this->showNotification = $count > 0;
    }

    public function syncNow()
    {
        $this->dispatch('sync-offline-data');
    }

    public function render()
    {
        return view('livewire.admin.offline-status');
    }
}
