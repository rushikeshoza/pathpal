<?php declare(strict_types=1);
// app/Services/Notification/NotificationService.php

namespace App\Services\Notification;

use App\DTO\Notification\NotificationDataDTO;
use App\Jobs\SendPushNotificationJob;
use App\Models\User;
use App\Repositories\NotificationRepository;
use App\Traits\NotificationTrait;

/**
 * Class NotificationService
 *
 * Implements notification business logic, supporting multi-channel delivery.
 *
 * @package App\Services\Notification
 */
class NotificationService
{
    use NotificationTrait;

    /**
     * NotificationService constructor.
     *
     * @param NotificationRepository $notificationRepository
     */
    public function __construct(
        private NotificationRepository $notificationRepository
    ) {
    }

    /**
     * @inheritDoc
     */
    public function send(User $user, string $typeCode, NotificationDataDTO $dto, array $channels = ['db', 'web_push']): void
    {
        $type = $this->notificationRepository->findTypeByCode($typeCode);
        // 1. Database Internal Logging
        if (in_array('db', $channels)) {
            $this->notificationRepository->create([
                'user_id'              => $user->id,
                'notification_type_id' => $type?->id ?? 0,
                'data'                 => [
                    'title'   => $dto->title,
                    'message' => $dto->body,
                    'url'     => $dto->url,
                    'extra'   => $dto->extraData,
                ],
                'is_read' => false,
            ]);
        }

        // 2. Web Push Notification
        if (in_array('web_push', $channels)) {
            $pushUrl = $dto->url ?? $this->resolveUrl($dto->extraData);

            SendPushNotificationJob::dispatch($user->id, [
                'title' => $dto->title,
                'body'  => $dto->body,
                'url'   => $pushUrl,
            ]);
        }
    }

    /**
     * @inheritDoc
     */
    public function prepareData(string $title, string $body, ?string $url = null, array $extraData = []): NotificationDataDTO
    {
        return new NotificationDataDTO(
            title:     $title,
            body:      $body,
            url:       $url,
            extraData: $extraData
        );
    }

    /**
     * @inheritDoc
     */
    public function resolveUrl(array $extraData): string
    {
        $module = $extraData['module'] ?? '';

        return match ($module) {
            'WORKSHOP' => $this->resolveWorkshopUrl($extraData),
            default    => route('frontend.index'),
        };
    }
}
