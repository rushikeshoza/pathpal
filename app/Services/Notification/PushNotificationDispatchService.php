<?php

namespace App\Services\Notification;

use App\Contracts\NotificationDispatchInterface;
use App\DTO\Notification\PushNotificationDTO;
use App\DTO\NotificationDTO;
use Illuminate\Support\Facades\Log;

class PushNotificationDispatchService implements NotificationDispatchInterface
{
    public function send(NotificationDTO $notificationDTO): void
    {
        if ($notificationDTO instanceof PushNotificationDTO) {
            // Logic to send push notification
            Log::info("Push notification sent");
        }
    }
}
