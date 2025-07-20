<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\Campaign;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class SchedulesSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $campaigns = Campaign::all();

        foreach ($teams as $team) {
            // Create campaign schedules
            foreach ($campaigns->where('team_id', $team->id) as $campaign) {
                $schedule = Schedule::create([
                    'user_id' => 1, // Assuming admin user with ID 1
                    'schedulable_type' => Campaign::class,
                    'schedulable_id' => $campaign->id,
                    'status' => ['active', 'paused'][array_rand([0,1])],
                    'start_time' => now(),
                    'end_time' => now()->addDays(30),
                    'time_zone' => 'UTC',
                    'days_of_week' => json_encode(['mon', 'tue', 'wed', 'thu', 'fri']),
                    'metadata' => json_encode([
                        'budget_pacing' => 'even',
                        'dayparting' => true,
                        'auto_pause' => true,
                        'auto_resume' => true,
                    ]),
                ]);

                // Create schedule tasks
                $this->createCampaignTasks($schedule);
            }


        }
    }

    private function createCampaignTasks(Schedule $schedule): void
    {
        // Add task metadata to schedule
        $schedule->metadata = json_encode([
            'tasks' => [
                [
                    'name' => 'Budget Pacing Check',
                    'type' => 'check',
                    'frequency' => 'daily',
                    'time' => '09:00',
                    'days' => ['mon', 'tue', 'wed', 'thu', 'fri'],
                    'action' => [
                        'type' => 'budget_check',
                        'params' => [
                            'alert_threshold' => 80,
                            'notification_channels' => ['email', 'slack'],
                        ],
                    ],
                ],
                [
                    'name' => 'Performance Monitor',
                    'type' => 'monitor',
                    'frequency' => 'hourly',
                    'action' => [
                        'type' => 'performance_check',
                        'params' => [
                            'metrics' => ['roas', 'cpa', 'ctr'],
                            'thresholds' => [
                                'roas' => 1.5,
                                'cpa' => 50,
                                'ctr' => 0.01,
                            ],
                        ],
                    ],
                ],
            ],
        ]);
        $schedule->save();
    }
}
