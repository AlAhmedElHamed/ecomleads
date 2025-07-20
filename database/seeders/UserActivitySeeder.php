<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Database\Seeder;

class UserActivitySeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $users = User::all();

        foreach ($teams as $team) {
            $teamUsers = $users->where('current_team_id', $team->id);
            
            foreach ($teamUsers as $user) {
                // Generate activities for the last 30 days
                for ($i = 0; $i < 30; $i++) {
                    $date = now()->subDays($i);
                    $activityCount = rand(3, 10);

                    for ($j = 0; $j < $activityCount; $j++) {
                        UserActivity::create([
                            'team_id' => $team->id,
                            'user_id' => $user->id,
                            'type' => $this->getRandomActivityType(),
                            'action' => $this->getRandomAction(),
                            'description' => $this->getActivityDescription(),
                            'metadata' => $this->getActivityMetadata(),
                            'ip_address' => fake()->ipv4,
                            'user_agent' => fake()->userAgent,
                            'created_at' => $date->addHours(rand(9, 17))->addMinutes(rand(0, 59)),
                        ]);
                    }
                }
            }
        }
    }

    private function getRandomActivityType(): string
    {
        return [
            'authentication',
            'campaign',
            'creative',
            'lead',
            'settings',
            'team',
            'billing',
            'report',
        ][array_rand([0,1,2,3,4,5,6,7])];
    }

    private function getRandomAction(): string
    {
        return [
            'create',
            'update',
            'delete',
            'view',
            'export',
            'import',
            'login',
            'logout',
        ][array_rand([0,1,2,3,4,5,6,7])];
    }

    private function getActivityDescription(): string
    {
        return [
            'Created new Facebook campaign',
            'Updated brand assets',
            'Generated monthly report',
            'Modified team settings',
            'Exported lead data',
            'Updated campaign budget',
            'Created new ad creative',
            'Modified targeting settings',
            'Generated performance report',
            'Updated billing information',
        ][array_rand([0,1,2,3,4,5,6,7,8,9])];
    }

    private function getActivityMetadata(): array
    {
        return [
            'platform' => ['facebook', 'instagram', 'tiktok', 'linkedin'][array_rand([0,1,2,3])],
            'status' => ['success', 'warning', 'error'][array_rand([0,1,2])],
            'duration' => rand(1, 300), // seconds
            'changes' => rand(1, 5),
            'impact_level' => ['low', 'medium', 'high'][array_rand([0,1,2])],
            'related_entities' => [
                'campaign_id' => rand(1, 100),
                'creative_id' => rand(1, 100),
                'lead_id' => rand(1, 100),
            ],
            'performance_metrics' => [
                'response_time' => rand(100, 1000),
                'memory_usage' => rand(10, 100),
                'query_count' => rand(1, 20),
            ],
        ];
    }
}
