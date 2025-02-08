<?php

namespace Tests\Feature\Livewire\Admin\Dashboard;

use App\Livewire\Admin\Dashboard\NotificationCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationCenterTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_shows_user_notifications()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        // Create notifications
        $user->notifications()->create([
            'id' => uuid_create(),
            'type' => 'App\\Notifications\\LeadAssigned',
            'data' => [
                'message' => 'New lead assigned',
                'action_text' => 'View Lead',
                'action_url' => '/leads/1'
            ]
        ]);

        Livewire::test(NotificationCenter::class)
            ->assertSee('New lead assigned')
            ->assertSee('View Lead');
    }

    /** @test */
    public function it_marks_notifications_as_read()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        // Create unread notification
        $notification = $user->notifications()->create([
            'id' => uuid_create(),
            'type' => 'App\\Notifications\\LeadAssigned',
            'data' => ['message' => 'Test notification']
        ]);

        Livewire::test(NotificationCenter::class)
            ->call('markAsRead', $notification->id)
            ->assertSet('notifications.0.read_at', fn ($readAt) => $readAt !== null);
    }

    /** @test */
    public function it_marks_all_notifications_as_read()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        // Create multiple unread notifications
        $user->notifications()->createMany([
            [
                'id' => uuid_create(),
                'type' => 'App\\Notifications\\LeadAssigned',
                'data' => ['message' => 'Test 1']
            ],
            [
                'id' => uuid_create(),
                'type' => 'App\\Notifications\\LeadAssigned',
                'data' => ['message' => 'Test 2']
            ]
        ]);

        Livewire::test(NotificationCenter::class)
            ->call('markAllAsRead')
            ->assertSet('notifications', fn ($notifications) => 
                collect($notifications)->every(fn ($n) => $n['read_at'] !== null)
            );
    }

    /** @test */
    public function it_shows_no_notifications_message()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        Livewire::test(NotificationCenter::class)
            ->assertSee('No notifications');
    }

    /** @test */
    public function it_handles_errors_gracefully()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        $this->actingAs($user);

        // Create invalid notification
        DatabaseNotification::create([
            'id' => uuid_create(),
            'type' => 'InvalidNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => []
        ]);

        Livewire::test(NotificationCenter::class)
            ->assertSee('An error occurred while loading this component');
    }
}
