<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    /**
     * Create an in-app notification for a user.
     *
     * @param int    $userId  The user to notify
     * @param string $type    Notification type (e.g., order_placed, kyc_approved)
     * @param string $title   Short title
     * @param string $body    Full notification message
     * @param array  $data    Related IDs (e.g., ['order_id' => 1, 'product_id' => 5])
     */
    public function create(int $userId, string $type, string $title, string $body, array $data = []): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ]);
    }
}
