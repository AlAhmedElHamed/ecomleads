<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\Notifications\NotificationService;
use Illuminate\Support\Collection;

class NotificationPanel extends Component
{
    public Collection $notifications;
    public bool $showPanel = false;
    public int $unreadCount = 0;

    protected $listeners = [
        'echo-private:App.Models.User.{user_id},notification.sent' => 'handleNewNotification',
        'markAsRead' => 'markAsRead',
        'clearAll' => 'clearAll',
    ];

    public function mount(NotificationService $notificationService)
    {
        $this->notifications = $notificationService->getUnreadNotifications(auth()->user());
        $this->unreadCount = $this->notifications->count();
    }

    public function handleNewNotification($notification)
    {
        $this->notifications->prepend($notification);
        $this->unreadCount++;
        
        $this->dispatch('notification-received', [
            'message' => $this->getNotificationMessage($notification),
            'type' => $notification['type'],
        ]);
    }

    public function markAsRead($notificationId)
    {
        app(NotificationService::class)->markAsRead(auth()->user(), $notificationId);
        
        $this->notifications = $this->notifications->map(function ($notification) use ($notificationId) {
            if ($notification['id'] === $notificationId) {
                $notification['read_at'] = now();
            }
            return $notification;
        });
        
        $this->unreadCount = $this->notifications->whereNull('read_at')->count();
    }

    public function clearAll()
    {
        app(NotificationService::class)->clearNotifications(auth()->user());
        $this->notifications = collect();
        $this->unreadCount = 0;
        $this->showPanel = false;
    }

    protected function getNotificationMessage($notification): string
    {
        return match ($notification['type']) {
            'lead_created' => "New lead received: {$notification['data']['name']}",
            'campaign_updated' => "Campaign '{$notification['data']['name']}' has been updated",
            'ad_account_status_changed' => "Ad account status changed to: {$notification['data']['status']}",
            default => 'New notification received',
        };
    }

    public function togglePanel()
    {
        $this->showPanel = !$this->showPanel;
    }

    public function render()
    {
        return view('livewire.notification-panel', [
            'notifications' => $this->notifications,
            'unreadCount' => $this->unreadCount,
        ]);
    }
}
