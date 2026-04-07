<?php

namespace App\Contracts;

use App\DTO\NotificationDTO;

interface NotificationDispatchInterface
{
    /**
     * Send a notification to the given notifiable entity.
     *
     * @param mixed $notifiable
     * @param array $data
     * @return void
     */
    public function send(NotificationDTO $notificationDTO): void;
}
