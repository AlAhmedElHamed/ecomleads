<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        // Delete all existing teams
        Team::query()->delete();

        // Create a default team
        $teamOwner = User::whereHas('roles', function ($query) {
            $query->where('name', 'team-owner');
        })->first();

        $team = Team::create([
            'name' => 'EcomLeads Support',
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
        $teamOwner->current_team_id = $team->id;
        $teamOwner->save();

        // Assign support agents to team
        $supportAgents = User::whereHas('roles', function ($query) {
            $query->where('name', 'support');
        })->get();

        foreach ($supportAgents as $agent) {
            $agent->teams()->attach($team->id);
            $agent->current_team_id = $team->id;
            $agent->save();
        }

        // Assign marketing manager to team
        $marketingManager = User::whereHas('roles', function ($query) {
            $query->where('name', 'marketing-manager');
        })->first();

        if ($marketingManager) {
            $marketingManager->teams()->attach($team->id);
            $marketingManager->current_team_id = $team->id;
            $marketingManager->save();
        }
    }
}
