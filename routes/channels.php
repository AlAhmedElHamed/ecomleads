<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('admin', function (User $user) {
    return $user->isAdmin();
});

Broadcast::channel('notifications.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('leads', function (User $user) {
    return $user->can('view leads');
});

Broadcast::channel('campaigns', function (User $user) {
    return $user->can('view campaigns');
});

Broadcast::channel('metrics', function (User $user) {
    return $user->can('view metrics');
});
