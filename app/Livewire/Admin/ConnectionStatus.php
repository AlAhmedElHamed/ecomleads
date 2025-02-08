<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class ConnectionStatus extends Component
{
    public $connectionStatus = 'checking';
    public $lastChecked = null;
    public $showStatus = false;

    protected $listeners = ['checkConnection'];

    public function mount()
    {
        $this->lastChecked = now();
    }

    public function checkConnection()
    {
        $this->lastChecked = now();
        $this->dispatch('echo:check');
    }

    public function updateStatus($status)
    {
        $this->connectionStatus = $status;
        $this->showStatus = $status !== 'connected';
    }

    public function render()
    {
        return view('livewire.admin.connection-status');
    }
}
