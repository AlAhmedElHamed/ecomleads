<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Notification;
use App\Models\Team;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    private array $notificationTypes = [
        'campaign_status' => [
            'title' => 'Campaign Status Update',
            'templates' => [
                'Campaign :campaign_name has been activated',
                'Campaign :campaign_name has been paused',
                'Campaign :campaign_name budget has been updated',
            ],
        ],
        'lead_status' => [
            'title' => 'Lead Status Update',
            'templates' => [
                'New lead received from :campaign_name',
                'Lead :lead_name has been qualified',
                'Lead :lead_name has been converted',
            ],
        ],
        'performance_alert' => [
            'title' => 'Performance Alert',
            'templates' => [
                'Campaign :campaign_name is performing above average',
                'Campaign :campaign_name needs attention',
                'Creative :creative_name is underperforming',
            ],
        ],
        'system_update' => [
            'title' => 'System Update',
            'templates' => [
                'New feature available: :feature_name',
                'System maintenance scheduled for :maintenance_date',
                'Platform update :version_number has been released',
            ],
        ],
    ];

    public function run(): void
    {
        // Create notifications for each team
        Team::all()->each(function ($team) {
            $this->createTeamNotifications($team);
        });

        // Create system-wide notifications
        $this->createSystemNotifications();
    }

    private function createTeamNotifications(Team $team): void
    {
        // Get team campaigns and leads
        $campaigns = Campaign::where('team_id', $team->id)->get();
        $leads = Lead::whereIn('campaign_id', $campaigns->pluck('id'))->get();

        // Create campaign status notifications
        $campaigns->each(function ($campaign) use ($team) {
            for ($i = 1; $i <= rand(2, 4); $i++) {
                $template = fake()->randomElement($this->notificationTypes['campaign_status']['templates']);
                $this->createNotification(
                    'campaign_status',
                    $team,
                    $template,
                    ['campaign_name' => $campaign->name],
                    now()->subDays(rand(1, 30))
                );
            }
        });

        // Create lead status notifications
        $leads->each(function ($lead) use ($team) {
            if (rand(0, 1)) { // 50% chance to create notification
                $template = fake()->randomElement($this->notificationTypes['lead_status']['templates']);
                $this->createNotification(
                    'lead_status',
                    $team,
                    $template,
                    [
                        'lead_name' => $lead->data['first_name'] . ' ' . $lead->data['last_name'],
                        'campaign_name' => $lead->campaign->name,
                    ],
                    $lead->created_at
                );
            }
        });

        // Create performance alerts
        $campaigns->each(function ($campaign) use ($team) {
            if (rand(0, 2) === 0) { // 33% chance to create notification
                $template = fake()->randomElement($this->notificationTypes['performance_alert']['templates']);
                $this->createNotification(
                    'performance_alert',
                    $team,
                    $template,
                    ['campaign_name' => $campaign->name],
                    now()->subDays(rand(1, 7))
                );
            }
        });
    }

    private function createSystemNotifications(): void
    {
        // Create system update notifications
        $features = ['Advanced Analytics', 'Automated Optimization', 'Enhanced Reporting'];
        $versions = ['2.1.0', '2.1.1', '2.2.0'];
        
        foreach ($features as $feature) {
            $template = $this->notificationTypes['system_update']['templates'][0];
            $this->createNotification(
                'system_update',
                Team::first(),
                $template,
                ['feature_name' => $feature],
                now()->subDays(rand(1, 30))
            );
        }

        // Create maintenance notifications
        $template = $this->notificationTypes['system_update']['templates'][1];
        $this->createNotification(
            'system_update',
            Team::first(),
            $template,
            ['maintenance_date' => now()->addDays(rand(1, 7))->format('Y-m-d H:i:s')],
            now()->subDays(rand(1, 3))
        );

        // Create version update notifications
        foreach ($versions as $version) {
            $template = $this->notificationTypes['system_update']['templates'][2];
            $this->createNotification(
                'system_update',
                Team::first(),
                $template,
                ['version_number' => $version],
                now()->subDays(rand(5, 45))
            );
        }
    }

    private function createNotification(
        string $type,
        Team $team,
        string $template,
        array $params,
        \DateTime $created_at
    ): void {
        // Replace parameters in template
        $message = $template;
        foreach ($params as $key => $value) {
            $message = str_replace(':' . $key, $value, $message);
        }

        // Create notification
        Notification::create([
            'type' => $type,
            'title' => $this->notificationTypes[$type]['title'],
            'message' => $message,
            'team_id' => $team->id,
            'data' => array_merge($params, [
                'type_category' => $type,
                'is_system_wide' => false,
            ]),
            'created_at' => $created_at,
            'read_at' => rand(0, 1) ? $created_at->addHours(rand(1, 24)) : null,
        ]);
    }
}
