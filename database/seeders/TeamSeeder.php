<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        // Get users by role
        $admin = User::whereHas('roles', function($q) {
            $q->where('name', 'admin');
        })->first();

        $teamOwner = User::whereHas('roles', function($q) {
            $q->where('name', 'team-owner');
        })->first();

        $marketingManager = User::whereHas('roles', function($q) {
            $q->where('name', 'marketing-manager');
        })->first();

        $supportUser = User::whereHas('roles', function($q) {
            $q->where('name', 'support');
        })->first();

        // Create teams
        $adminTeam = Team::create([
            'name' => 'Admin Team',
            'owner_id' => $admin->id,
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

        $ownerTeam = Team::create([
            'name' => 'Owner Team',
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

        // Set current team for users
        $admin->current_team_id = $adminTeam->id;
        $admin->save();
        $adminTeam->users()->attach($admin->id);

        // For team owner, we need to reassign the role with the team_id
        $teamOwner->current_team_id = $ownerTeam->id;
        $teamOwner->save();
        $ownerTeam->users()->attach($teamOwner->id);
        
        // Clear existing role and reassign with team_id
        $teamOwnerRole = \App\Models\Role::where('name', 'team-owner')->first();
        DB::table('role_user')->where('user_id', $teamOwner->id)->where('role_id', $teamOwnerRole->id)->delete();
        DB::table('role_user')->insert([
            'user_id' => $teamOwner->id,
            'role_id' => $teamOwnerRole->id,
            'team_id' => $ownerTeam->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Add marketing manager to owner team
        if ($marketingManager) {
            $marketingManager->current_team_id = $ownerTeam->id;
            $marketingManager->save();
            $ownerTeam->users()->attach($marketingManager->id);
        }

        // Add support user to admin team
        if ($supportUser) {
            $supportUser->current_team_id = $adminTeam->id;
            $supportUser->save();
            $adminTeam->users()->attach($supportUser->id);
        }
    }
}
