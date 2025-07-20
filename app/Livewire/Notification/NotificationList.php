<?php

namespace App\Livewire\Notification;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\DatabaseNotification;

class NotificationList extends Component
{
    use WithPagination;

    public $perPage = 10;
    public $filter = 'all'; // all, unread, read
    public $search = '';

    protected $queryString = [
        'filter' => ['except' => 'all'],
        'search' => ['except' => ''],
    ];

    public function getNotifications()
    {
        return Auth::user()
            ->notifications()
            ->when($this->filter === 'unread', fn($query) => $query->whereNull('read_at'))
            ->when($this->filter === 'read', fn($query) => $query->whereNotNull('read_at'))
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('data->message', 'like', '%' . $this->search . '%')
                      ->orWhere('data->title', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->paginate($this->perPage);
    }

    public function markAsRead($notificationId)
    {
        $notification = DatabaseNotification::findOrFail($notificationId);
        
        if ($notification->notifiable_id !== Auth::id()) {
            return;
        }

        $notification->markAsRead();
        $this->dispatch('notification-read');
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        $this->dispatch('all-notifications-read');
    }

    public function deleteNotification($notificationId)
    {
        $notification = DatabaseNotification::findOrFail($notificationId);
        
        if ($notification->notifiable_id !== Auth::id()) {
            return;
        }

        $notification->delete();
        $this->dispatch('notification-deleted');
    }

    public function deleteAllNotifications()
    {
        Auth::user()->notifications()->delete();
        $this->dispatch('all-notifications-deleted');
    }

    public function render()
    {
        return view('livewire.notification.notification-list', [
            'notifications' => $this->getNotifications(),
            'unreadCount' => Auth::user()->unreadNotifications->count(),
        ]);
    }
}
