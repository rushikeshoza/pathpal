<?php declare(strict_types=1);

// app/Mail/UserReportMail.php

namespace App\Mail;

use App\DTO\Community\ReportUserDTO;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Notifies support when a user has been reported.
 */
class UserReportMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    private string $reporterName;

    private string $reportedName;

    /**
     * @param  ReportUserDTO  $dto
     */
    public function __construct(
        private readonly ReportUserDTO $dto,
    ) {
        $this->reporterName = $this->resolveUserName($this->dto->reporterUserId);
        $this->reportedName = $this->resolveUserName($this->dto->reportedUserId);
    }

    /**
     * @return Envelope
     */
    public function envelope(): Envelope
    {
        $subject = sprintf(
            '[REPORT] %s reported %s',
            $this->reporterName,
            $this->reportedName,
        );

        return new Envelope(subject: $subject);
    }

    /**
     * @return Content
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.user-report',
            with: [
                'reporterName'   => $this->reporterName,
                'reportedName'   => $this->reportedName,
                'reporterUserId' => $this->dto->reporterUserId,
                'reportedUserId' => $this->dto->reportedUserId,
                'reportReason'   => $this->dto->message,
            ],
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    private function resolveUserName(int $userId): string
    {
        $user = User::query()->find($userId);

        if (! $user) {
            return 'User ' . $userId;
        }

        $fullName = trim((string) ($user->first_name ?? '') . ' ' . (string) ($user->last_name ?? ''));

        if ($fullName !== '') {
            return $fullName;
        }

        return (string) ($user->name ?? ('User ' . $userId));
    }
}
