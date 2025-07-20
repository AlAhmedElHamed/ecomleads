<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;

class UnifiedNavigation extends Component
{
    public $menuItems = [];
    public $quickActions = [];

    public function __construct()
    {
        $this->menuItems = $this->getMenuItems();
        $this->quickActions = $this->getQuickActions();
    }

    protected function getMenuItems()
    {
        $user = Auth::user();
        $items = [];

        // Common items for all users
        $items[] = [
            'label' => 'Dashboard',
            'icon' => 'home',
            'route' => 'dashboard',
            'active' => request()->routeIs('dashboard'),
        ];

        // Lead Management
        if ($user->can('view leads')) {
            $items[] = [
                'label' => 'Leads',
                'icon' => 'users',
                'route' => 'leads.index',
                'active' => request()->routeIs('leads.*'),
                'children' => [
                    [
                        'label' => 'All Leads',
                        'route' => 'leads.index',
                        'active' => request()->routeIs('leads.index'),
                    ],
                    [
                        'label' => 'Create Lead',
                        'route' => 'leads.create',
                        'active' => request()->routeIs('leads.create'),
                    ],
                    [
                        'label' => 'Lead Forms',
                        'route' => 'leads.forms',
                        'active' => request()->routeIs('leads.forms'),
                    ],
                ],
            ];
        }

        // Campaign Management
        if ($user->can('view campaigns')) {
            $items[] = [
                'label' => 'Campaigns',
                'icon' => 'bullhorn',
                'route' => 'campaigns.index',
                'active' => request()->routeIs('campaigns.*'),
                'children' => [
                    [
                        'label' => 'All Campaigns',
                        'route' => 'campaigns.index',
                        'active' => request()->routeIs('campaigns.index'),
                    ],
                    [
                        'label' => 'Create Campaign',
                        'route' => 'campaigns.create',
                        'active' => request()->routeIs('campaigns.create'),
                    ],
                    [
                        'label' => 'A/B Tests',
                        'route' => 'campaigns.ab-tests',
                        'active' => request()->routeIs('campaigns.ab-tests'),
                    ],
                ],
            ];
        }

        // Analytics & Reports
        if ($user->can('view reports')) {
            $items[] = [
                'label' => 'Analytics',
                'icon' => 'chart-bar',
                'route' => 'analytics',
                'active' => request()->routeIs('analytics'),
                'children' => [
                    [
                        'label' => 'Performance',
                        'route' => 'analytics.performance',
                        'active' => request()->routeIs('analytics.performance'),
                    ],
                    [
                        'label' => 'ROI Analysis',
                        'route' => 'analytics.roi',
                        'active' => request()->routeIs('analytics.roi'),
                    ],
                    [
                        'label' => 'Custom Reports',
                        'route' => 'analytics.reports',
                        'active' => request()->routeIs('analytics.reports'),
                    ],
                ],
            ];
        }

        // Team Management
        if ($user->can('view team')) {
            $items[] = [
                'label' => 'Team',
                'icon' => 'users-group',
                'route' => 'team.dashboard',
                'active' => request()->routeIs('team.*'),
                'children' => [
                    [
                        'label' => 'Team Overview',
                        'route' => 'team.dashboard',
                        'active' => request()->routeIs('team.dashboard'),
                    ],
                    [
                        'label' => 'Members',
                        'route' => 'team.members',
                        'active' => request()->routeIs('team.members'),
                    ],
                    [
                        'label' => 'Billing',
                        'route' => 'team.billing',
                        'active' => request()->routeIs('team.billing'),
                    ],
                    [
                        'label' => 'Campaigns',
                        'route' => 'team.campaigns',
                        'active' => request()->routeIs('team.campaigns'),
                    ],
                    [
                        'label' => 'Analytics & Tracking',
                        'route' => 'team.analytics-tracking',
                        'active' => request()->routeIs('team.analytics-tracking'),
                    ],
                    [
                        'label' => 'Communication Hub',
                        'route' => 'team.communication-hub',
                        'active' => request()->routeIs('team.communication-hub'),
                    ],
                ],
            ];
        }

        // Support System
        if ($user->can('view support')) {
            $items[] = [
                'label' => 'Support',
                'icon' => 'support',
                'route' => 'support.dashboard',
                'active' => request()->routeIs('support.*'),
                'children' => [
                    [
                        'label' => 'Tickets',
                        'route' => 'support.tickets.index',
                        'active' => request()->routeIs('support.tickets.*'),
                    ],
                    [
                        'label' => 'Knowledge Base',
                        'route' => 'support.kb.index',
                        'active' => request()->routeIs('support.kb.*'),
                    ],
                ],
            ];
        }

        // Asset Management
        if ($user->can('view assets')) {
            $items[] = [
                'label' => 'Assets',
                'icon' => 'photograph',
                'route' => 'assets.index',
                'active' => request()->routeIs('assets.*'),
                'children' => [
                    [
                        'label' => 'Asset Library',
                        'route' => 'assets.index',
                        'active' => request()->routeIs('assets.index'),
                    ],
                    [
                        'label' => 'Upload Asset',
                        'route' => 'assets.create',
                        'active' => request()->routeIs('assets.create'),
                    ],
                    [
                        'label' => 'Categories',
                        'route' => 'assets.categories',
                        'active' => request()->routeIs('assets.categories'),
                    ],
                ],
            ];
        }

        // Social Media Integration
        if ($user->can('manage social')) {
            $items[] = [
                'label' => 'Social Media',
                'icon' => 'share',
                'route' => 'social.accounts',
                'active' => request()->routeIs('social.*'),
                'children' => [
                    [
                        'label' => 'Accounts',
                        'route' => 'social.accounts',
                        'active' => request()->routeIs('social.accounts'),
                    ],
                    [
                        'label' => 'Campaigns',
                        'route' => 'social.campaigns',
                        'active' => request()->routeIs('social.campaigns'),
                    ],
                    [
                        'label' => 'Analytics',
                        'route' => 'social.analytics',
                        'active' => request()->routeIs('social.analytics'),
                    ],
                ],
            ];
        }

        // Budget & Scheduling
        if ($user->can('manage budgets')) {
            $items[] = [
                'label' => 'Budget',
                'icon' => 'currency-dollar',
                'route' => 'budgets.index',
                'active' => request()->routeIs('budgets.*') || request()->routeIs('schedules.*'),
                'children' => [
                    [
                        'label' => 'All Budgets',
                        'route' => 'budgets.index',
                        'active' => request()->routeIs('budgets.index'),
                    ],
                    [
                        'label' => 'Create Budget',
                        'route' => 'budgets.create',
                        'active' => request()->routeIs('budgets.create'),
                    ],
                    [
                        'label' => 'Schedules',
                        'route' => 'schedules.index',
                        'active' => request()->routeIs('schedules.index'),
                    ],
                    [
                        'label' => 'Create Schedule',
                        'route' => 'schedules.create',
                        'active' => request()->routeIs('schedules.create'),
                    ],
                ],
            ];
        }

        // User Activity
        if ($user->can('view activity')) {
            $items[] = [
                'label' => 'Activity',
                'icon' => 'chart-bar',
                'route' => 'activity.index',
                'active' => request()->routeIs('activity.*'),
                'children' => [
                    [
                        'label' => 'Activity Log',
                        'route' => 'activity.index',
                        'active' => request()->routeIs('activity.index'),
                    ],
                    [
                        'label' => 'Performance',
                        'route' => 'activity.performance',
                        'active' => request()->routeIs('activity.performance'),
                    ],
                    [
                        'label' => 'Staff Metrics',
                        'route' => 'activity.staff',
                        'active' => request()->routeIs('activity.staff'),
                    ],
                ],
            ];
        }

        // Notifications
        if ($user->can('view notifications')) {
            $items[] = [
                'label' => 'Notifications',
                'icon' => 'bell',
                'route' => 'notifications.index',
                'active' => request()->routeIs('notifications.*'),
                'children' => [
                    [
                        'label' => 'All Notifications',
                        'route' => 'notifications.index',
                        'active' => request()->routeIs('notifications.index'),
                    ],
                    [
                        'label' => 'Preferences',
                        'route' => 'notifications.preferences',
                        'active' => request()->routeIs('notifications.preferences'),
                    ],
                    [
                        'label' => 'Unread',
                        'route' => 'notifications.unread',
                        'active' => request()->routeIs('notifications.unread'),
                        'livewire' => true,
                    ],
                ],
            ];
        }

        // Payments & Billing
        if ($user->can('manage payments')) {
            $items[] = [
                'label' => 'Payments',
                'icon' => 'credit-card',
                'route' => 'payments.transactions',
                'active' => request()->routeIs('payments.*'),
                'children' => [
                    [
                        'label' => 'Transactions',
                        'route' => 'payments.transactions',
                        'active' => request()->routeIs('payments.transactions'),
                    ],
                    [
                        'label' => 'Verifications',
                        'route' => 'payments.verifications',
                        'active' => request()->routeIs('payments.verifications'),
                    ],
                ],
            ];
        }

        // Security Settings
        if ($user->can('manage security')) {
            $items[] = [
                'label' => 'Security',
                'icon' => 'shield-check',
                'route' => 'security.settings',
                'active' => request()->routeIs('security.*') || request()->routeIs('2fa.*'),
                'children' => [
                    [
                        'label' => 'Two-Factor Auth',
                        'route' => '2fa.settings',
                        'active' => request()->routeIs('2fa.*'),
                    ],
                    [
                        'label' => 'API Tokens',
                        'route' => 'security.tokens',
                        'active' => request()->routeIs('security.tokens'),
                    ],
                ],
            ];
        }

        // Admin Section
        if ($user->can('admin')) {
            $items[] = [
                'label' => 'Admin',
                'icon' => 'cog',
                'route' => 'admin.dashboard',
                'active' => request()->routeIs('admin.*'),
                'children' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'admin.dashboard',
                        'active' => request()->routeIs('admin.dashboard'),
                    ],
                    [
                        'label' => 'Analytics',
                        'route' => 'admin.analytics',
                        'active' => request()->routeIs('admin.analytics'),
                    ],
                    [
                        'label' => 'System Health',
                        'route' => 'admin.system-health',
                        'active' => request()->routeIs('admin.system-health'),
                    ],
                    [
                        'label' => 'Users',
                        'route' => 'admin.users',
                        'active' => request()->routeIs('admin.users'),
                    ],
                    [
                        'label' => 'Settings',
                        'route' => 'admin.settings',
                        'active' => request()->routeIs('admin.settings'),
                    ],
                ],
            ];
        }

        // Analytics Dashboard
        if ($user->can('view analytics')) {
            $items[] = [
                'label' => 'Analytics',
                'icon' => 'chart-pie',
                'route' => 'analytics.dashboard',
                'active' => request()->routeIs('analytics.*'),
                'children' => [
                    [
                        'label' => 'Lead Quality',
                        'route' => 'analytics.leads.quality',
                        'active' => request()->routeIs('analytics.leads.quality'),
                    ],
                    [
                        'label' => 'Quality Trends',
                        'route' => 'analytics.leads.trends',
                        'active' => request()->routeIs('analytics.leads.trends'),
                    ],
                    [
                        'label' => 'Campaign Insights',
                        'route' => 'analytics.campaigns',
                        'active' => request()->routeIs('analytics.campaigns'),
                    ],
                    [
                        'label' => 'Export Reports',
                        'route' => 'analytics.export',
                        'active' => request()->routeIs('analytics.export'),
                    ],
                ],
            ];
        }

        // Creative Studio
        if ($user->can('manage creatives')) {
            $items[] = [
                'label' => 'Creative Studio',
                'icon' => 'photograph',
                'route' => 'creative.dashboard',
                'active' => request()->routeIs('creative.*'),
                'children' => [
                    [
                        'label' => 'Image Editor',
                        'route' => 'creative.images',
                        'active' => request()->routeIs('creative.images.*'),
                    ],
                    [
                        'label' => 'Video Editor',
                        'route' => 'creative.videos',
                        'active' => request()->routeIs('creative.videos.*'),
                    ],
                    [
                        'label' => 'Templates',
                        'route' => 'creative.templates',
                        'active' => request()->routeIs('creative.templates.*'),
                    ],
                    [
                        'label' => 'Brand Guidelines',
                        'route' => 'creative.brand',
                        'active' => request()->routeIs('creative.brand.*'),
                    ],
                    [
                        'label' => 'Platform Preview',
                        'route' => 'creative.preview',
                        'active' => request()->routeIs('creative.preview.*'),
                    ],
                ],
            ];
        }

        return $items;
    }

    protected function getQuickActions()
    {
        $user = Auth::user();
        $actions = [];

        if ($user->can('create leads')) {
            $actions[] = [
                'label' => 'New Lead',
                'icon' => 'user-plus',
                'route' => 'leads.create',
            ];
        }

        if ($user->can('create campaigns')) {
            $actions[] = [
                'label' => 'New Campaign',
                'icon' => 'plus-circle',
                'route' => 'campaigns.create',
            ];
        }

        if ($user->can('create tickets')) {
            $actions[] = [
                'label' => 'New Ticket',
                'icon' => 'ticket',
                'route' => 'support.tickets.create',
            ];
        }

        return $actions;
    }

    public function render()
    {
        return view('components.unified-navigation');
    }
}
