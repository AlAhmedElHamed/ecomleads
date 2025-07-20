<?php

namespace App\View\Composers;

use Illuminate\View\View;

class NavigationComposer
{
    public function compose(View $view)
    {
        $navigation = [
            // Dashboard
            [
                'name' => 'Dashboard',
                'icon' => 'home',
                'route' => 'team.dashboard',
                'active' => request()->routeIs('team.dashboard'),
            ],
            
            // Core Features
            [
                'name' => 'Campaigns',
                'icon' => 'megaphone',
                'route' => 'team.campaigns',
                'active' => request()->routeIs('team.campaigns*'),
            ],
            [
                'name' => 'Leads',
                'icon' => 'users',
                'route' => 'team.leads',
                'active' => request()->routeIs('team.leads*'),
            ],
            
            // Analytics & Reports
            [
                'name' => 'Analytics',
                'icon' => 'chart-bar',
                'route' => 'team.analytics',
                'active' => request()->routeIs('team.analytics*'),
            ],
            [
                'name' => 'Reports',
                'icon' => 'document-report',
                'route' => 'team.reports',
                'active' => request()->routeIs('team.reports*'),
            ],
            [
                'name' => 'Performance',
                'icon' => 'trending-up',
                'route' => 'team.performance',
                'active' => request()->routeIs('team.performance*'),
            ],
            
            // Team & Communication
            [
                'name' => 'Members',
                'icon' => 'user-group',
                'route' => 'team.members',
                'active' => request()->routeIs('team.members*'),
            ],
            [
                'name' => 'Communication',
                'icon' => 'chat-alt-2',
                'route' => 'team.communication',
                'active' => request()->routeIs('team.communication*'),
            ],
            
            // Assets & Resources
            [
                'name' => 'Brand Assets',
                'icon' => 'photograph',
                'route' => 'team.brand-assets',
                'active' => request()->routeIs('team.brand-assets*'),
            ],
            
            // Settings & Administration
            [
                'name' => 'Billing',
                'icon' => 'credit-card',
                'route' => 'team.billing',
                'active' => request()->routeIs('team.billing*'),
            ],
            [
                'name' => 'Integrations',
                'icon' => 'puzzle',
                'route' => 'team.integrations',
                'active' => request()->routeIs('team.integrations*'),
            ],
            [
                'name' => 'Audit',
                'icon' => 'shield-check',
                'route' => 'team.audit',
                'active' => request()->routeIs('team.audit*'),
            ],
            [
                'name' => 'Settings',
                'icon' => 'cog',
                'route' => 'team.settings',
                'active' => request()->routeIs('team.settings'),
            ],
            [
                'name' => 'Support',
                'icon' => 'lifebuoy',
                'route' => 'support.dashboard',
                'active' => request()->routeIs('support.*'),
                'role' => 'support',
            ],
            [
                'name' => 'Marketing',
                'icon' => 'presentation-chart-line',
                'route' => 'marketing.dashboard',
                'active' => request()->routeIs('marketing.*'),
                'role' => 'marketing-manager',
            ],
            [
                'name' => 'Integrations',
                'icon' => 'share',
                'route' => 'team.integrations',
                'active' => request()->routeIs('team.integrations'),
                'role' => 'team-owner',
            ],
        ];

        $view->with('navigation', $navigation);
    }
}
