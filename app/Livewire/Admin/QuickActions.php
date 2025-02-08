<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Computed;

class QuickActions extends Component
{
    #[Computed]
    public function actions()
    {
        return [
            [
                'name' => 'Create Team',
                'description' => 'Create a new team in the system',
                'icon' => 'users',
                'route' => 'admin.teams.create',
                'color' => 'indigo'
            ],
            [
                'name' => 'Add User',
                'description' => 'Add a new user to the system',
                'icon' => 'user-plus',
                'route' => 'admin.users.create',
                'color' => 'green'
            ],
            [
                'name' => 'System Health',
                'description' => 'View system health and performance',
                'icon' => 'chart-bar',
                'route' => 'admin.system.health',
                'color' => 'blue'
            ],
            [
                'name' => 'View Logs',
                'description' => 'Check system logs and activities',
                'icon' => 'document-text',
                'route' => 'admin.logs',
                'color' => 'gray'
            ],
            [
                'name' => 'Manage Roles',
                'description' => 'Configure user roles and permissions',
                'icon' => 'shield-check',
                'route' => 'admin.roles',
                'color' => 'purple'
            ],
            [
                'name' => 'Cache Management',
                'description' => 'Clear and manage system cache',
                'icon' => 'refresh',
                'route' => 'admin.cache',
                'color' => 'red'
            ]
        ];
    }

    public function executeAction($action)
    {
        // Handle special actions that need server-side processing
        match($action) {
            'clear-cache' => $this->clearCache(),
            'sync-users' => $this->syncUsers(),
            'backup-db' => $this->backupDatabase(),
            default => null
        };

        $this->dispatch('quick-action-executed', action: $action);
    }

    protected function clearCache()
    {
        \Artisan::call('cache:clear');
        $this->dispatch('notify', type: 'success', message: 'Cache cleared successfully');
    }

    protected function syncUsers()
    {
        \Artisan::call('users:sync');
        $this->dispatch('notify', type: 'success', message: 'User synchronization started');
    }

    protected function backupDatabase()
    {
        \Artisan::call('backup:run', ['--only-db' => true]);
        $this->dispatch('notify', type: 'success', message: 'Database backup started');
    }

    public function render()
    {
        return view('livewire.admin.quick-actions', [
            'availableActions' => $this->actions
        ]);
    }
}
