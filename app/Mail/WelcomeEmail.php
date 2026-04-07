<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\DTO\Notification\EmailDTO;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The email data transfer object.
     *
     * @var EmailDTO
     */
    protected $emailDTO;

    /**
     * Create a new message instance.
     */
    public function __construct(EmailDTO $emailDTO)
    {
        $this->emailDTO = $emailDTO;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailDTO->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.welcome',
            with: [
                'subject' => $this->emailDTO->subject,
                'body' => $this->emailDTO->emailBody,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];
        foreach ($this->emailDTO->attachments as $attachment) {
            if (isset($attachment['data']) && isset($attachment['name'])) {
                $attachments[] = \Illuminate\Mail\Mailables\Attachment::fromData(
                    fn() => $attachment['data'],
                    $attachment['name']
                )->withMime($attachment['mime'] ?? 'text/calendar');
            }
        }
        return $attachments;
    }
}
