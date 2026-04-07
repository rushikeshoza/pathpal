<?php declare(strict_types=1);
// app/DTO/Workshop/WorkshopAlertDTO.php

namespace App\DTO\Workshop;

/**
 * Class WorkshopAlertDTO
 *
 * Immutable DTO for workshop alert subscription data.
 *
 * @package App\DTO\Workshop
 */
class WorkshopAlertDTO
{
    /**
     * WorkshopAlertDTO constructor.
     *
     * @param int|null $userId
     * @param string   $alertType
     * @param string|null $subscribedAt
     */
    public function __construct(
        public readonly ?int $userId = null,
        public readonly string $alertType = 'workshop_alert',
        public readonly ?string $subscribedAt = null,
    ) {
    }

    /**
     * Create a DTO instance from an array.
     *
     * @param  array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            userId: $data['user_id'] ?? null,
            alertType: $data['alert_type'] ?? 'workshop_alert',
            subscribedAt: $data['subscribed_at'] ?? null,
        );
    }

    /**
     * Convert the DTO to an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'user_id'       => $this->userId,
            'alert_type'    => $this->alertType,
            'subscribed_at' => $this->subscribedAt,
        ];
    }
}
