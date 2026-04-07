<?php declare(strict_types=1);
// app/Repositories/NotificationRepository.php

namespace App\Repositories;

use App\Models\Notification;
use App\Models\NotificationType;

/**
 * Class NotificationRepository
 *
 * Repository for database operations regarding notifications.
 * Does not use a contract as per project requirements.
 *
 * @package App\Repositories
 */
class NotificationRepository extends BaseRepository
{
    /**
     * NotificationRepository constructor.
     *
     * @param Notification $model
     */
    public function __construct(Notification $model)
    {
        parent::__construct($model);
    }

    /**
     * Find a notification type by its code.
     *
     * @param  string $code
     * @return NotificationType|null
     */
    public function findTypeByCode(string $code): ?NotificationType
    {
        return NotificationType::where('code', $code)->first();
    }
}
