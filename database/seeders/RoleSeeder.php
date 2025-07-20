<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Delete all existing roles
        Role::query()->delete();

        // Create roles
        $roles = [
            [
                'name' => 'super-admin',
                'display_name' => 'Super Admin',
                'description' => 'Super Admin has full access to all features',
                'permissions' => ['*'],
            ],
            [
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'Admin has access to most features',
                'permissions' => [
                    'manage_users', 'manage_roles', 'manage_teams',
                    'manage_campaigns', 'view_analytics', 'manage_team',
                    'manage_tickets', 'view_knowledge_base'
                ],
            ],
            [
                'name' => 'team-owner',
                'display_name' => 'Team Owner',
                'description' => 'Team owner has full access to team settings and management',
                'permissions' => [
                    'manage_campaigns',
                    'create_campaigns',
                    'delete_campaigns',
                    'view_campaigns',
                    'view_analytics',
                    'manage_leads',
                    'create_leads',
                    'export_leads',
                    'manage_budgets',
                    'manage_billing',
                    'manage_creatives',
                    'view_activity',
                    'view_notifications',
                    'viewTeam',
                    'viewTeamAnalytics',
                    'manageTeamSettings',
                    'manage_team_members',
                    'invite_team_members',
                    'remove_team_members',
                    'update_team_member_roles'
                ],
            ],
            [
                'name' => 'marketing-manager',
                'display_name' => 'Marketing Manager',
                'description' => 'Marketing Manager can manage campaigns and view analytics',
                'permissions' => [
                    'manage_campaigns',
                    'view_campaigns',
                    'create_campaigns',
                    'delete_campaigns',
                    'view_analytics',
                    'manage_leads',
                    'create_leads',
                    'export_leads',
                    'manage_budgets',
                    'manage_creatives',
                    'view_activity',
                    'view_notifications'
                ],
            ],
            [
                'name' => 'support',
                'display_name' => 'Support',
                'description' => 'Support can view and manage support tickets',
                'permissions' => [
                    'manage_tickets',
                    'view_knowledge_base',
                    'view_campaigns',
                    'view_analytics'
                ],
            ],
            [
                'name' => 'customer',
                'display_name' => 'Customer',
                'description' => 'Customer can create and view their own support tickets',
                'permissions' => ['create_tickets', 'view_own_tickets'],
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
