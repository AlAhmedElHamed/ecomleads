<?php

namespace App\Livewire\Notifications;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\DatabaseNotification;

class NotificationList extends Component
{
    use WithPagination;

    public $unreadCount = 0;
    public $showDropdown = false;

    public function mount()
    {
        $this->unreadCount = Auth::user()->unreadNotifications()->count();
    }

    #[On('echo-private:user.{userId},new-lead')]
    public function handleNewLead($payload)
    {
        $this->unreadCount++;
        $this->dispatch('notification-received', [
            'message' => "New lead received from {$payload['campaign_name']}",
            'type' => 'success'
        ]);
    }

    public function markAsRead(string $notificationId)
    {
        $notification = DatabaseNotification::find($notificationId);
        
        if ($notification && $notification->notifiable_id === Auth::id()) {
            $notification->markAsRead();
            $this->unreadCount = max(0, $this->unreadCount - 1);
        }
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        $this->unreadCount = 0;
    }

    public function toggleDropdown()
    {
        $this->showDropdown = !$this->showDropdown;
    }

    public function render()
    {
        return view('livewire.notifications.notification-list', [
            'notifications' => Auth::user()
                ->notifications()
                ->latest()
                ->paginate(10),
        ]);
    }
}
