<?php

namespace Tests\Feature\Livewire;

use App\Http\Livewire\NotificationCenter;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationCenterTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test */
    public function it_shows_notifications()
    {
        $notifications = Notification::factory()
            ->count(3)
            ->create(['user_id' => $this->user->id]);

        Livewire::actingAs($this->user)
            ->test(NotificationCenter::class)
            ->assertSee($notifications->first()->title)
            ->assertSee($notifications->first()->message);
    }

    /** @test */
    public function it_marks_notification_as_read()
    {
        $notification = Notification::factory()
            ->create([
                'user_id' => $this->user->id,
                'read_at' => null
            ]);

        Livewire::actingAs($this->user)
            ->test(NotificationCenter::class)
            ->call('markAsRead', $notification->id)
            ->assertEmitted('notificationRead');

        $this->assertNotNull($notification->fresh()->read_at);
    }

    /** @test */
    public function it_marks_all_notifications_as_read()
    {
        Notification::factory()
            ->count(3)
            ->create([
                'user_id' => $this->user->id,
                'read_at' => null
            ]);

        Livewire::actingAs($this->user)
            ->test(NotificationCenter::class)
            ->call('markAllAsRead')
            ->assertEmitted('allNotificationsRead');

        $this->assertEquals(
            0,
            Notification::where('user_id', $this->user->id)
                ->whereNull('read_at')
                ->count()
        );
    }

    /** @test */
    public function it_deletes_notification()
    {
        $notification = Notification::factory()
            ->create(['user_id' => $this->user->id]);

        Livewire::actingAs($this->user)
            ->test(NotificationCenter::class)
            ->call('delete', $notification->id)
            ->assertEmitted('notificationDeleted');

        $this->assertDatabaseMissing('notifications', [
            'id' => $notification->id
        ]);
    }

    /** @test */
    public function it_handles_real_time_notifications()
    {
        $component = Livewire::actingAs($this->user)
            ->test(NotificationCenter::class);

        $newNotification = Notification::factory()->create([
            'user_id' => $this->user->id
        ]);

        // Simulate real-time notification
        $component->emit('notificationReceived', $newNotification->toArray());

        $component->assertSee($newNotification->title)
            ->assertSee($newNotification->message);
    }

    /** @test */
    public function it_handles_websocket_connection_errors()
    {
        $component = Livewire::actingAs($this->user)
            ->test(NotificationCenter::class);

        // Simulate WebSocket connection error
        $component->emit('echo:error', 'Connection failed');

        $component->assertSee('Unable to connect to notification service');
    }

    /** @test */
    public function it_reconnects_after_connection_loss()
    {
        $component = Livewire::actingAs($this->user)
            ->test(NotificationCenter::class);

        // Simulate connection loss and reconnection
        $component->emit('echo:error', 'Connection lost')
            ->assertSee('Unable to connect to notification service')
            ->emit('echo:connected')
            ->assertDontSee('Unable to connect to notification service');
    }
}
