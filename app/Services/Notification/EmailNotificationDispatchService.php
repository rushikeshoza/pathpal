<?php

declare(strict_types=1);

// app/Services/Notification/EmailNotificationDispatchService.php

namespace App\Services\Notification;

use App\DTO\Notification\EmailDTO;
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Dispatches transactional HTML emails (welcome, forgot password, workplace import summary, etc.).
 *
 * Uses {@see Mail::send()} so the message is handed to the configured mailer in the current process.
 * Queuing a {@see WelcomeEmail} via {@see Mail::queue()} creates a nested {@see \Illuminate\Mail\SendQueuedMailable}
 * job, which can delay delivery until another worker picks it up and is harder to debug; large serialized payloads
 * (e.g. CSV attachments) can also make queued mailables fragile.
 */
class EmailNotificationDispatchService
{
    /**
     * @param EmailDTO $emailDTO
     * @return void
     * @throws Throwable When the mail transport fails (logged before rethrow).
     */
    public function send(EmailDTO $emailDTO): void
    {
        try {
            Mail::to($emailDTO->toEmail)->queue(new WelcomeEmail($emailDTO));
        } catch (Throwable $e) {
            app('logging')->logErr($e);

            throw $e;
        }

        app('logging')->logInfo(msg: 'Email notification sent', data: [
            'email' => $emailDTO->toEmail,
            'subject' => $emailDTO->subject,
            'body' => $emailDTO->emailBody,
        ]);
    }
}
