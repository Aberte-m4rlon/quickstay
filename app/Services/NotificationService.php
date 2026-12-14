<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;

class NotificationService
{
    public static function notify(
        User|int $recipient,
        string $type,
        string $title,
        string $body,
        ?string $actionUrl = null,
        array $data = []
    ): AppNotification {
        $userId = $recipient instanceof User ? $recipient->id : $recipient;

        return AppNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'action_url' => $actionUrl,
            'data' => $data,
            'is_read' => false,
        ]);
    }
}
