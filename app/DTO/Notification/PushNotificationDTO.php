<?php

namespace App\DTO\Notification;

use App\DTO\NotificationDTO;
use App\Enums\NotificationTypeEnum;

/**
 * Class PushNotificationDTO
 *
 * Data Transfer Object (DTO) for sending push notifications.
 */
class PushNotificationDTO extends NotificationDTO
{
    /**
     * The message to be sent in the notification.
     *
     * @var string
     */
    public $notificationMessage;

    /**
     * The ID of the device to which the notification will be sent.
     *
     * @var string|null
     */
    public $deviceType;

    /**
     * The token of the device to which the notification will be sent.
     *
     * @var string|null
     */
    public $deviceToken;

    /**
     * PushNotificationDTO constructor.
     *
     * @param string $notificationMessage The message to be sent in the notification.
     * @param string|null $deviceType The ID of the device to which the notification will be sent.
     * @param string|null $deviceToken The token of the device to which the notification will be sent.
     */
    public function __construct(
        string $notificationMessage,
        ?string $deviceType = null,
        ?string $deviceToken = null
    ) {
        $this->type = NotificationTypeEnum::PUSH->value;
        $this->notificationMessage = $notificationMessage;
        $this->deviceType = $deviceType;
        $this->deviceToken = $deviceToken;
    }
}
