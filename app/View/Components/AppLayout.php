<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    public function getNavigation()
    {
        $navigation = [];

        if (auth()->user()->hasRole('admin')) {
            $navigation = [
                [
                    'name' => 'Dashboard',
                    'route' => 'admin.dashboard',
                    'icon' => 'home'
                ],
                [
                    'name' => 'Analytics',
                    'route' => 'admin.analytics',
                    'icon' => 'chart-bar'
                ],
                [
                    'name' => 'Leads',
                    'route' => 'admin.leads.index',
                    'icon' => 'users'
                ],
                [
                    'name' => 'Reports',
                    'route' => 'admin.reports.index',
                    'icon' => 'document-report'
                ]
            ];
        } elseif (auth()->user()->hasRole('team-owner')) {
            $navigation = [
                [
                    'name' => 'Dashboard',
                    'route' => 'team.dashboard',
                    'icon' => 'home'
                ],
                [
                    'name' => 'Campaigns',
                    'route' => 'team.campaigns',
                    'icon' => 'speakerphone'
                ],
                [
                    'name' => 'Analytics',
                    'route' => 'team.analytics',
                    'icon' => 'chart-bar'
                ],
                [
                    'name' => 'Members',
                    'route' => 'team.members',
                    'icon' => 'users'
                ],
                [
                    'name' => 'Budget',
                    'route' => 'team.budget',
                    'icon' => 'currency-dollar'
                ],
                [
                    'name' => 'Leads',
                    'route' => 'team.leads',
                    'icon' => 'user-group'
                ],
                [
                    'name' => 'Settings',
                    'route' => 'team.settings',
                    'icon' => 'cog'
                ]
            ];
        }

        return $navigation;
    }

    public function render(): View
    {
        return view('layouts.app', [
            'navigation' => $this->getNavigation()
        ]);
    }
}
