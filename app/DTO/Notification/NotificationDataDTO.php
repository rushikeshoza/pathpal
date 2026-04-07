<?php declare(strict_types=1);
// app/DTO/Notification/NotificationDataDTO.php

namespace App\DTO\Notification;

use App\DTO\NotificationDTO;
use App\Enums\NotificationTypeEnum;

/**
 * Class NotificationDataDTO
 *
 * Data Transfer Object for multi-channel notification data.
 *
 * @package App\DTO\Notification
 */
class NotificationDataDTO extends NotificationDTO
{
    /**
     * @var string
     */
    public string $title;

    /**
     * @var string
     */
    public string $body;

    /**
     * @var string|null
     */
    public ?string $url;

    /**
     * @var array
     */
    public array $extraData;

    /**
     * NotificationDataDTO constructor.
     *
     * @param string      $title
     * @param string      $body
     * @param string|null $url
     * @param array       $extraData
     */
    public function __construct(string $title, string $body, ?string $url = null, array $extraData = [])
    {
        parent::__construct(NotificationTypeEnum::PUSH->value);
        $this->title = $title;
        $this->body = $body;
        $this->url = $url;
        $this->extraData = $extraData;
    }
}
