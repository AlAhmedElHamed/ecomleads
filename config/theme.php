<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Theme Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure the theme settings for your application.
    | This includes dark mode settings, customization options, and
    | default preferences.
    |
    */

    'default' => env('APP_THEME', 'light'),

    'available_themes' => [
        'light' => [
            'name' => 'Light',
            'colors' => [
                'primary' => '#3B82F6',
                'secondary' => '#6B7280',
                'success' => '#10B981',
                'danger' => '#EF4444',
                'warning' => '#F59E0B',
                'info' => '#3B82F6',
                'background' => '#FFFFFF',
                'surface' => '#F3F4F6',
                'text' => '#1F2937',
                'text-secondary' => '#4B5563',
                'border' => '#E5E7EB',
                'divider' => '#E5E7EB',
                'input' => '#F9FAFB',
                'input-focus' => '#FFFFFF',
                'input-border' => '#D1D5DB',
                'input-border-focus' => '#3B82F6',
                'shadow' => 'rgba(0, 0, 0, 0.1)',
                'shadow-lg' => 'rgba(0, 0, 0, 0.1)',
            ],
        ],
        'dark' => [
            'name' => 'Dark',
            'colors' => [
                'primary' => '#60A5FA',
                'secondary' => '#9CA3AF',
                'success' => '#34D399',
                'danger' => '#F87171',
                'warning' => '#FBBF24',
                'info' => '#60A5FA',
                'background' => '#111827',
                'surface' => '#1F2937',
                'text' => '#F9FAFB',
                'text-secondary' => '#D1D5DB',
                'border' => '#374151',
                'divider' => '#374151',
                'input' => '#374151',
                'input-focus' => '#1F2937',
                'input-border' => '#4B5563',
                'input-border-focus' => '#60A5FA',
                'shadow' => 'rgba(0, 0, 0, 0.25)',
                'shadow-lg' => 'rgba(0, 0, 0, 0.5)',
            ],
        ],
    ],

    'dashboard' => [
        'customizable_widgets' => [
            'metrics' => [
                'title' => 'Key Metrics',
                'description' => 'Display important business metrics',
                'default_position' => 1,
                'removable' => false,
            ],
            'recent_activity' => [
                'title' => 'Recent Activity',
                'description' => 'Show latest activities',
                'default_position' => 2,
                'removable' => true,
            ],
            'quick_actions' => [
                'title' => 'Quick Actions',
                'description' => 'Common tasks and actions',
                'default_position' => 3,
                'removable' => false,
            ],
            'notifications' => [
                'title' => 'Notifications',
                'description' => 'System notifications and alerts',
                'default_position' => 4,
                'removable' => true,
            ],
        ],
        'default_layout' => [
            ['id' => 'metrics', 'position' => 1, 'visible' => true],
            ['id' => 'recent_activity', 'position' => 2, 'visible' => true],
            ['id' => 'quick_actions', 'position' => 3, 'visible' => true],
            ['id' => 'notifications', 'position' => 4, 'visible' => true],
        ],
    ],
];
