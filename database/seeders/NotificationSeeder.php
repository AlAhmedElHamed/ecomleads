<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $team = Team::first();
        $user = User::first();
        
        if (!$team || !$user) {
            return;
        }

        // Create system notifications
        $this->createNotification(
            'App\Notifications\SystemUpdate',
            $user,
            [
                'message' => 'New feature available: Advanced Analytics',
                'feature_name' => 'Advanced Analytics',
                'type_category' => 'system_update',
                'is_system_wide' => false
            ],
            now()->subDays(15)
        );

        $this->createNotification(
            'App\Notifications\SecurityAlert',
            $user,
            [
                'message' => 'Security Update Required',
                'alert_type' => 'security_update',
                'severity' => 'high',
                'action_required' => true
            ],
            now()->subDays(10)
        );

        // Create campaign notifications
        $this->createNotification(
            'App\Notifications\CampaignUpdate',
            $user,
            [
                'message' => 'Campaign performance update',
                'campaign_id' => 1,
                'metrics' => [
                    'impressions' => 15000,
                    'clicks' => 500,
                    'conversions' => 50
                ]
            ],
            now()->subDays(5)
        );

        // Create lead notifications
        $this->createNotification(
            'App\Notifications\NewLead',
            $user,
            [
                'message' => 'New Lead Received',
                'lead_id' => 1,
                'source' => 'website_form'
            ],
            now()->subDays(2)
        );

        // Create team notifications
        $this->createNotification(
            'App\Notifications\TeamInvite',
            $user,
            [
                'message' => 'New Team Member Invitation',
                'invitee_email' => 'newmember@example.com',
                'role' => 'member',
                'expires_at' => now()->addDays(7)->toDateTimeString()
            ],
            now()->subDay()
        );
    }

    private function createNotification(string $type, User $notifiable, array $data, Carbon $createdAt): void
    {
        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => $type,
            'notifiable_type' => get_class($notifiable),
            'notifiable_id' => $notifiable->id,
            'data' => json_encode($data),
            'read_at' => null,
            'created_at' => $createdAt,
            'updated_at' => now()
        ]);
    }
}
