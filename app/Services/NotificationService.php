<?php

// app/Services/NotificationService.php
namespace App\Services;

use App\Models\Notification;
use Illuminate\Support\Collection;

class NotificationService
{
    public function send(int $userId, string $type, array $payload): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'type'    => $type,          
            'data'    => $payload,       
        ]);
    }

    public function sendToMany(array $userIds, string $type, array $payload): void
    {
        $rows = array_map(fn ($uid) => [
            'user_id'    => $uid,
            'type'       => $type,
            'data'       => $payload,
            'created_at' => now(),
            'updated_at' => now(),
        ], $userIds);

        Notification::insert($rows);
    }

    public function listUnread(int $userId, int $limit = 20)
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public function countUnread(int $userId)
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->orderByDesc('created_at')
            ->count();
    }

    public function paginate(int $userId, int $perPage = 15)
    {
        return Notification::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function markAllAsRead(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
