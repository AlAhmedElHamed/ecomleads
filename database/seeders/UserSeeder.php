<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Delete all existing users
        User::query()->delete();

        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create team owner
        $teamOwner = User::create([
            'name' => 'Team Owner',
            'email' => 'team@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Assign team owner role
        $teamOwnerRole = Role::where('name', 'team-owner')->first();
        $teamOwner->roles()->attach($teamOwnerRole->id);

        // Create marketing manager
        $marketingManager = User::create([
            'name' => 'Marketing Manager',
            'email' => 'marketing@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create support agent
        $supportAgent = User::create([
            'name' => 'Support Agent',
            'email' => 'support@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create customer
        $customer = User::create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create default team
        $team = Team::create([
            'name' => 'Default Team',
            'user_id' => $teamOwner->id,
            'owner_id' => $teamOwner->id
        ]);

        // Set current team for users
        $teamOwner->current_team_id = $team->id;
        $teamOwner->save();
        
        $marketingManager->current_team_id = $team->id;
        $marketingManager->save();
        
        $supportAgent->current_team_id = $team->id;
        $supportAgent->save();

        // Add users to team with roles and permissions
        $team->members()->attach($teamOwner->id, [
            'role' => 'team-owner',
            'permissions' => json_encode(['manage_campaigns', 'manage_budgets', 'manage_members'])
        ]);
        
        $team->members()->attach($marketingManager->id, [
            'role' => 'marketing-manager',
            'permissions' => json_encode(['manage_campaigns', 'manage_budgets'])
        ]);
        
        $team->members()->attach($supportAgent->id, [
            'role' => 'support',
            'permissions' => json_encode([])
        ]);

        // Assign roles with team context
        $admin->roles()->attach(Role::where('name', 'admin')->first());
        
        $teamOwnerRole = Role::where('name', 'team-owner')->first();
        $teamOwner->roles()->attach($teamOwnerRole->id, ['team_id' => $team->id]);
        
        $marketingManagerRole = Role::where('name', 'marketing-manager')->first();
        $marketingManager->roles()->attach($marketingManagerRole->id, ['team_id' => $team->id]);
        
        $supportRole = Role::where('name', 'support')->first();
        $supportAgent->roles()->attach($supportRole->id, ['team_id' => $team->id]);
        
        $customerRole = Role::where('name', 'customer')->first();
        $customer->roles()->attach($customerRole->id);
    }
}
