<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Team;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        // Create admin user
        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'remember_token' => Str::random(10),
            'profile' => [
                'company_name' => 'EcomLeads Admin',
                'position' => 'Administrator',
                'industry' => 'Technology',
                'account_type' => 'admin',
            ],
        ]);
        
        $adminRole = Role::where('name', 'admin')->firstOrFail();
        $adminUser->roles()->syncWithoutDetaching([$adminRole->id]);

        // Create team owner
        $teamOwner = User::create([
            'name' => 'Team Owner',
            'email' => 'team@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'remember_token' => Str::random(10),
            'profile' => [
                'company_name' => 'EcomLeads Team',
                'position' => 'Team Owner',
                'industry' => 'Technology',
                'account_type' => 'team_owner',
            ],
        ]);
        
        $teamOwnerRole = Role::where('name', 'team-owner')->firstOrFail();
        $teamOwner->roles()->syncWithoutDetaching([$teamOwnerRole->id]);

        // Create marketing manager
        $marketingManager = User::create([
            'name' => 'Marketing Manager',
            'email' => 'marketing@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'remember_token' => Str::random(10),
            'profile' => [
                'company_name' => 'EcomLeads Marketing',
                'position' => 'Marketing Manager',
                'industry' => 'Technology',
                'account_type' => 'marketing_manager',
            ],
        ]);
        
        $marketingManagerRole = Role::where('name', 'marketing-manager')->firstOrFail();
        $marketingManager->roles()->syncWithoutDetaching([$marketingManagerRole->id]);

        // Create support user
        $supportUser = User::create([
            'name' => 'Support User',
            'email' => 'support@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'remember_token' => Str::random(10),
            'profile' => [
                'company_name' => 'EcomLeads Support',
                'position' => 'Support Staff',
                'industry' => 'Technology',
                'account_type' => 'support',
            ],
        ]);
        
        $supportUserRole = Role::where('name', 'support')->firstOrFail();
        $supportUser->roles()->syncWithoutDetaching([$supportUserRole->id]);

        // Create a test team
        $team = Team::create([
            'name' => 'Test Team',
            'owner_id' => $teamOwner->id,
            'settings' => [
                'notifications' => [
                    'email' => true,
                    'slack' => false,
                ],
                'permissions' => [
                    'can_create_campaigns' => true,
                    'can_edit_team_settings' => true,
                ],
            ],
        ]);

        // Assign users to team
        $teamOwner->teams()->attach($team->id);
        $marketingManager->teams()->attach($team->id);
        $supportUser->teams()->attach($team->id);

        // Set current team for users
        $teamOwner->current_team_id = $team->id;
        $teamOwner->save();

        $marketingManager->current_team_id = $team->id;
        $marketingManager->save();

        $supportUser->current_team_id = $team->id;
        $supportUser->save();

        Schema::enableForeignKeyConstraints();
    }
}
