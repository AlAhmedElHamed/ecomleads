<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;
use App\Events\NotificationReceived;
use App\Traits\WithErrorBoundary;

class NotificationCenter extends Component
{
    use WithErrorBoundary;

    public $showAll = false;
    protected $listeners = ['echo:notifications,NotificationReceived' => '$refresh'];

    #[Computed]
    public function unreadCount()
    {
        return Auth::user()->unreadNotifications()->count();
    }

    #[Computed]
    public function notifications()
    {
        $query = Auth::user()->notifications();
        
        if (!$this->showAll) {
            $query->unread()->limit(5);
        }

        return $query->get()->map(function($notification) {
            return [
                'id' => $notification->id,
                'type' => class_basename($notification->type),
                'message' => $notification->data['message'] ?? '',
                'action_text' => $notification->data['action_text'] ?? null,
                'action_url' => $notification->data['action_url'] ?? null,
                'created_at' => $notification->created_at->diffForHumans(),
                'read_at' => $notification->read_at,
            ];
        });
    }

    public function mount()
    {
        $this->listen();
    }

    public function listen()
    {
        $userId = Auth::id();
        $this->dispatch("echo:private-notifications.{$userId},notification.received", function ($event) {
            $this->dispatch('refresh-notifications');
        });
    }

    public function getListeners()
    {
        return [
            'refresh-notifications' => '$refresh',
            "echo:private-notifications." . Auth::id() . ",notification.received" => '$refresh'
        ];
    }

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()
            ->notifications()
            ->where('id', $notificationId)
            ->first();

        if ($notification) {
            $notification->markAsRead();
            event(new NotificationReceived($notification, Auth::id()));
        }
    }

    public function markAllAsRead()
    {
        $notifications = Auth::user()->unreadNotifications;
        foreach ($notifications as $notification) {
            $notification->markAsRead();
            event(new NotificationReceived($notification, Auth::id()));
        }
    }

    public function toggleShowAll()
    {
        $this->showAll = !$this->showAll;
    }

    public function render()
    {
        return view('livewire.admin.dashboard.notification-center');
    }
}
