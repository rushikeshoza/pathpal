<?php declare(strict_types=1);
// app/DTO/Frontend/WorkshopMeetingDTO.php

namespace App\DTO\Frontend;

/**
 * Class WorkshopMeetingDTO
 *
 * Immutable DTO for passing Zoom meeting data to the frontend.
 *
 * @package App\DTO\Frontend
 */
class WorkshopMeetingDTO
{
    /**
     * WorkshopMeetingDTO constructor.
     *
     * @param string $signature
     * @param string $meetingNumber
     * @param string $sdkKey
     * @param string $userName
     * @param string $userEmail
     * @param string $password
     * @param string $workshopTitle
     * @param string|null $videoUrl
     */
    public function __construct(
        public readonly string $signature,
        public readonly string $meetingNumber,
        public readonly string $sdkKey,
        public readonly string $userName,
        public readonly string $userEmail,
        public readonly string $password,
        public readonly string $workshopTitle,
        public readonly ?string $videoUrl = null,
    ) {
    }

    /**
     * Convert the DTO to an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'signature' => $this->signature,
            'meeting_number' => $this->meetingNumber,
            'sdk_key' => $this->sdkKey,
            'user_name' => $this->userName,
            'user_email' => $this->userEmail,
            'password' => $this->password,
            'workshop_title' => $this->workshopTitle,
            'video_url' => $this->videoUrl,
        ];
    }
}
