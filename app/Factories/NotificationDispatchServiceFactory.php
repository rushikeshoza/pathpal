<?php

namespace App\Factories;

use App\Services\Notification\EmailNotificationDispatchService;
use App\Services\Notification\PushNotificationDispatchService;
use App\Services\Notification\SmsNotificationDispatchService;
use App\Enums\NotificationTypeEnum;
use Illuminate\Support\Facades\App;
use InvalidArgumentException;

class NotificationDispatchServiceFactory
{
    public function create(int $type)
    {
        switch ($type) {
            case 1:
                return App::make(SmsNotificationDispatchService::class);
            case 2:
                return App::make(EmailNotificationDispatchService::class);
            case 3:
                return App::make(PushNotificationDispatchService::class);
            default:
                throw new InvalidArgumentException('Invalid notification type');
        }
    }
}
