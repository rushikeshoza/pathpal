<?php

namespace App\DTO\Notification;

use App\DTO\NotificationDTO;
use App\Enums\NotificationTypeEnum;

/**
 * Class SmsDTO
 *
 * Data Transfer Object (DTO) for sending SMS notifications.
 */
class SmsDTO extends NotificationDTO
{
    /**
     * The mobile number to which the SMS will be sent.
     *
     * @var string
     */
    public $mobileNo;

    /**
     * The body of the SMS message.
     *
     * @var string|null
     */
    public $smsBody;

    /**
     * SmsDTO constructor.
     *
     * @param string $mobileNo The mobile number to which the SMS will be sent.
     * @param string|null $smsBody The body of the SMS message.
     */
    public function __construct(
        string $mobileNo,
        ?string $smsBody = null
    ) {
        $this->type = NotificationTypeEnum::SMS->value;
        $this->mobileNo = $mobileNo;
        $this->smsBody = $smsBody;
    }
}
