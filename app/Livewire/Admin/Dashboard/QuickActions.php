<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Traits\WithErrorBoundary;

class QuickActions extends Component
{
    use WithErrorBoundary;

    #[Computed]
    public function actions()
    {
        return [
            [
                'title' => 'Add New Lead',
                'description' => 'Create a new lead in the system',
                'icon' => 'user-plus',
                'route' => 'leads.create',
                'color' => 'blue'
            ],
            [
                'title' => 'Create Campaign',
                'description' => 'Start a new marketing campaign',
                'icon' => 'megaphone',
                'route' => 'campaigns.create',
                'color' => 'purple'
            ],
            [
                'title' => 'Generate Report',
                'description' => 'Create a custom analytics report',
                'icon' => 'document-chart-bar',
                'route' => 'reports.index',
                'color' => 'green'
            ],
            [
                'title' => 'Manage Team',
                'description' => 'Add or update team members',
                'icon' => 'users',
                'route' => 'team.members',
                'color' => 'yellow'
            ]
        ];
    }

    public function render()
    {
        return view('livewire.admin.dashboard.quick-actions');
    }
}
