<?php declare(strict_types=1);
// app/Repositories/Frontend/WorkshopBookingRepository.php

namespace App\Repositories\Frontend;

use App\Enums\DatabaseWorkshopBookingStatusEnum;
use App\Models\WorkshopBooking;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class WorkshopBookingRepository
 *
 * @package App\Repositories\Frontend
 */
class WorkshopBookingRepository extends BaseRepository
{
    /**
     * WorkshopBookingRepository constructor.
     *
     * @param WorkshopBooking $model
     */
    public function __construct(WorkshopBooking $model)
    {
        parent::__construct($model);
    }

    /**
     * Check if a workshop is booked by a user with specific status(es).
     *
     * @param int $workshopId
     * @param int|null $userId
     * @param string|array $status
     * @return bool
     */
    public function isWorkshopBookedByUser(
        int $workshopId,
        ?int $userId,
        string|array $status = [DatabaseWorkshopBookingStatusEnum::BOOKED->value, DatabaseWorkshopBookingStatusEnum::COMPLETED->value]
    ): bool {
        if ($userId === null) {
            return false;
        }

        $query = $this->model->where('workshop_id', '=', $workshopId)
            ->where('user_id', '=', $userId);

        if (is_array($status)) {
            $query->whereIn('status', $status);
        } else {
            $query->where('status', '=', $status);
        }

        return $query->exists();
    }

    /**
     * @param  int     $workshopId
     * @param  int     $userId
     * @param  string|array|null  $status
     * @return bool
     */
    public function exists(int $workshopId, int $userId, $status = null): bool
    {
        $query = $this->model->where('workshop_id', $workshopId)
            ->where('user_id', $userId);

        if ($status) {
            if (is_array($status)) {
                $query->whereIn('status', $status);
            } else {
                $query->where('status', $status);
            }
        }

        return $query->exists();
    }

    /**
     * @param  int     $workshopId
     * @param  string  $status
     * @return int
     */
    public function countByStatus(int $workshopId, string $status): int
    {
        return $this->model->where('workshop_id', $workshopId)
            ->where('status', $status)
            ->count();
    }

    /**
     * @param  string|null  $paymentIntentId
     * @return bool
     */
    public function existsByPaymentIntent(?string $paymentIntentId): bool
    {
        if (empty($paymentIntentId)) {
            return false;
        }

        return $this->model->where('stripe_payment_intent_id', $paymentIntentId)->exists();
    }
}
