<?php

namespace App\Services\Notification;

use App\Contracts\NotificationDispatchInterface;
use App\DTO\Notification\SmsDTO;
use App\DTO\NotificationDTO;
use Illuminate\Support\Facades\Log;

class SmsNotificationDispatchService implements NotificationDispatchInterface
{
    public function send(NotificationDTO $notificationDTO): void
    {
        if ($notificationDTO instanceof SmsDTO) {
            // Logic to send SMS notification
            Log::info("SMS notification sent");
        }
    }
}
