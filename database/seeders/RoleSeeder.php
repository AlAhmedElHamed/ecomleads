<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        // Schema::disableForeignKeyConstraints();

        // Delete existing roles
        // DB::table('roles')->delete();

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
                'permissions' => ['manage_users', 'manage_roles', 'manage_teams'],
            ],
            [
                'name' => 'team-owner',
                'display_name' => 'Team Owner',
                'description' => 'Team Owner can manage their team and campaigns',
                'permissions' => ['manage_team', 'manage_campaigns', 'view_analytics'],
            ],
            [
                'name' => 'marketing-manager',
                'display_name' => 'Marketing Manager',
                'description' => 'Marketing Manager can manage campaigns and view analytics',
                'permissions' => ['manage_campaigns', 'view_analytics'],
            ],
            [
                'name' => 'support',
                'display_name' => 'Support',
                'description' => 'Support can view and manage support tickets',
                'permissions' => ['manage_tickets', 'view_knowledge_base'],
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        // Re-enable foreign key checks
        // Schema::enableForeignKeyConstraints();
    }
}
