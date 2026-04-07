<?php declare(strict_types=1);
// app/Services/Workshop/WorkshopAlertService.php

namespace App\Services\Workshop;

use App\DTO\Workshop\WorkshopAlertDTO;
use App\Repositories\WorkshopAlertRepository;

/**
 * Class WorkshopAlertService
 *
 * Handles logic for subscribing users to workshop alerts.
 *
 * @package App\Services\Workshop
 */
class WorkshopAlertService
{
    /**
     * @var WorkshopAlertRepository
     */
    private WorkshopAlertRepository $alertRepository;

    /**
     * WorkshopAlertService constructor.
     *
     * @param WorkshopAlertRepository $alertRepository
     */
    public function __construct(WorkshopAlertRepository $alertRepository)
    {
        $this->alertRepository = $alertRepository;
    }

    /**
     * Register a user for workshop availability alerts.
     *
     * @param  int    $userId
     * @param  string $type
     * @return bool
     */
    public function registerAlert(int $userId, string $type = 'workshop_alert'): bool
    {
        $existing = $this->alertRepository->findByUserAndType($userId, $type);

        if ($existing) {
            return false;
        }

        $dto = WorkshopAlertDTO::fromArray([
            'user_id'       => $userId,
            'alert_type'    => $type,
            'subscribed_at' => now()->toDateTimeString(),
        ]);

        $this->alertRepository->create($dto);

        return true;
    }
}
