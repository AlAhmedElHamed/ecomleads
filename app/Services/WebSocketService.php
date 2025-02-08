<?php

namespace App\Services;

use Illuminate\Support\Facades\Redis;
use App\Events\MetricsUpdated;
use App\Events\NotificationReceived;

class WebSocketService
{
    protected $redis;

    public function __construct()
    {
        $this->redis = Redis::connection();
    }

    public function broadcastMetricsUpdate(array $metrics): void
    {
        broadcast(new MetricsUpdated($metrics))->toOthers();
    }

    public function broadcastNotification($notification, int $userId): void
    {
        broadcast(new NotificationReceived($notification, $userId))->toOthers();
    }

    public function getOnlineUsers(): array
    {
        $users = [];
        $keys = $this->redis->keys('presence-admin.*');
        
        foreach ($keys as $key) {
            $members = $this->redis->hgetall($key);
            foreach ($members as $member) {
                $data = json_decode($member, true);
                if ($data && isset($data['user_id'])) {
                    $users[$data['user_id']] = $data;
                }
            }
        }

        return $users;
    }

    public function isUserOnline(int $userId): bool
    {
        $onlineUsers = $this->getOnlineUsers();
        return isset($onlineUsers[$userId]);
    }

    public function getUsersInChannel(string $channel): array
    {
        $members = $this->redis->hgetall("presence-{$channel}");
        return array_map(function ($member) {
            return json_decode($member, true);
        }, $members);
    }
}
