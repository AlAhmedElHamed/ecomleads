<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    // System role constants
    public const SUPER_ADMIN = 'super-admin';
    public const ADMIN = 'admin';
    public const TEAM_OWNER = 'team-owner';
    public const MARKETING_MANAGER = 'marketing-manager';
    public const SUPPORT = 'support';

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'permissions',
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'role_user')
                    ->withPivot('team_id')
                    ->withTimestamps();
    }

    public static function getAllPermissions(): array
    {
        return [
            'leads' => [
                'view_leads' => 'View Leads',
                'create_leads' => 'Create Leads',
                'manage_leads' => 'Manage Leads',
                'export_leads' => 'Export Leads',
                'delete_leads' => 'Delete Leads',
            ],
            'campaigns' => [
                'view_campaigns' => 'View Campaigns',
                'create_campaigns' => 'Create Campaigns',
                'manage_campaigns' => 'Manage Campaigns',
                'delete_campaigns' => 'Delete Campaigns',
            ],
            'teams' => [
                'view_team' => 'View Team',
                'manage_team' => 'Manage Team',
            ],
            'reports' => [
                'view_reports' => 'View Reports',
                'create_reports' => 'Create Reports',
                'export_reports' => 'Export Reports',
            ],
            'analytics' => [
                'view_analytics' => 'View Analytics',
                'export_analytics' => 'Export Analytics',
            ],
            'support' => [
                'view_support' => 'View Support',
                'create_tickets' => 'Create Tickets',
                'manage_tickets' => 'Manage Tickets',
            ],
            'assets' => [
                'view_assets' => 'View Assets',
                'manage_assets' => 'Manage Assets',
            ],
            'social' => [
                'manage_social' => 'Manage Social Media',
            ],
            'budgets' => [
                'manage_budgets' => 'Manage Budgets',
            ],
            'creatives' => [
                'manage_creatives' => 'Manage Creatives',
            ],
            'activity' => [
                'view_activity' => 'View Activity',
                'view_notifications' => 'View Notifications',
            ],
            'payments' => [
                'manage_payments' => 'Manage Payments',
            ],
            'security' => [
                'manage_security' => 'Manage Security',
            ],
            'admin' => [
                'admin' => 'Full Admin Access',
            ],
        ];
    }

    public function permissions(): array
    {
        if ($this->name === self::ADMIN) {
            return array_merge(...array_values(self::getAllPermissions()));
        }

        return is_array($this->attributes['permissions']) 
            ? $this->attributes['permissions'] 
            : json_decode($this->attributes['permissions'] ?? '[]', true);
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions());
    }
}
