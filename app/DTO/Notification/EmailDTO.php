<?php

namespace App\DTO\Notification;

use App\DTO\NotificationDTO;
use App\Enums\NotificationTypeEnum;

/**
 * Class EmailDTO
 *
 * Data Transfer Object (DTO) for sending Email notifications.
 */
class EmailDTO extends NotificationDTO
{
    /**
     * The email address from which the email is sent.
     *
     * @var string
     */
    public $fromEmail;

    /**
     * The from name from which the email is sent.
     *
     * @var string
     */
    public $fromName;

    /**
     * The email address to which the email is sent.
     *
     * @var array|null
     */
    public array $toEmail;

    /**
     * The subject of the email.
     *
     * @var string|null
     */
    public $subject;

    /**
     * The email address to which the email is carbon copied (CC).
     *
     * @var array|null
     */
    public array $ccEmail;

    /**
     * The email address to which the email is blind carbon copied (BCC).
     *
     * @var array|null
     */
    public array $bccEmail;

    /**
     * The email address to which the reply should be sent.
     *
     * @var string|null
     */
    public $replyToEmail;

    /**
     * The body of the email.
     *
     * @var string
     */
    public $emailBody;
    
    /**
     * @var array
     */
    public array $attachments = [];

    /**
     * Class constructor.
     *
     * @param array $toEmail The recipient email addresses.
     * @param string $subject The subject of the email.
     * @param string $emailBody The body content of the email.
     * @param array|null $ccEmail The CC email addresses (optional).
     * @param array|null $bccEmail The BCC email addresses (optional).
     * @param array $options Optional extra settings: fromEmail, fromName, replyToEmail.
     */
    public function __construct(
        array $toEmail,
        string $subject,
        string $emailBody,
        ?array $ccEmail = null,
        ?array $bccEmail = null,
        array $options = []
    ) {
        $this->type = NotificationTypeEnum::EMAIL->value;
        $this->toEmail = $toEmail;
        $this->subject = $subject;
        $this->emailBody = $emailBody;
        $this->ccEmail = $ccEmail ? $ccEmail : [];
        $this->bccEmail = $bccEmail ? $bccEmail : [];
        $this->fromEmail = $options['fromEmail'] ?? config('mail.from.address');
        $this->fromName = $options['fromName'] ?? config('mail.from.name');
        $this->replyToEmail = $options['replyToEmail'] ?? config('mail.from.reply_to');
        $this->attachments = $options['attachments'] ?? [];
    }
}
