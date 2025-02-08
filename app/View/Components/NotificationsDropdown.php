<?php

namespace App\View\Components;

use Illuminate\View\Component;

class NotificationsDropdown extends Component
{
    public function __construct()
    {
        //
    }

    public function render()
    {
        $notifications = auth()->user()->unreadNotifications()->take(5)->get();
        
        return view('components.notifications-dropdown', [
            'notifications' => $notifications,
            'count' => auth()->user()->unreadNotifications()->count()
        ]);
    }
}
