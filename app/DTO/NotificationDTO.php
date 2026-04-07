<?php

namespace App\DTO;

use App\Enums\NotificationTypeEnum;

class NotificationDTO
{
    /**
     * @var int The type of notification (e.g., SMS, EMAIL, PUSH).
     */
    public $type;

    /**
     * NotificationDTO constructor.
     *
     * @param int $type The type of notification.
     * @param array $data The data required to send the notification.
     */
    public function __construct(int $type)
    {
        $this->type = $type;
    }
}
