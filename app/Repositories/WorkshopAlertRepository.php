<?php declare(strict_types=1);
// app/Repositories/WorkshopAlertRepository.php

namespace App\Repositories;

use App\DTO\Workshop\WorkshopAlertDTO;
use App\Models\WorkshopAlert;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class WorkshopAlertRepository
 *
 * Handles database operations for Workshop Alerts.
 *
 * @package App\Repositories
 */
class WorkshopAlertRepository
{
    /**
     * Create a new workshop alert subscription.
     *
     * @param  WorkshopAlertDTO $dto
     * @return WorkshopAlert
     */
    public function create(WorkshopAlertDTO $dto): WorkshopAlert
    {
        return WorkshopAlert::create($dto->toArray());
    }

    /**
     * Find an existing alert subscription by user ID and type.
     *
     * @param  int    $userId
     * @param  string $type
     * @return WorkshopAlert|null
     */
    public function findByUserAndType(int $userId, string $type): ?WorkshopAlert
    {
        return WorkshopAlert::where('user_id', $userId)
            ->where('alert_type', $type)
            ->first();
    }
}
