<?php declare(strict_types=1);
// app/Services/Workshop/WorkshopReviewService.php

namespace App\Services\Workshop;

use App\Repositories\Frontend\WorkshopReviewRepository;
use App\Repositories\Frontend\WorkshopBookingRepository;
use App\Contracts\Frontend\IWorkshopRepository;
use App\Enums\DatabaseWorkshopBookingStatusEnum;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Exceptions\WorkshopException;

/**
 * Class WorkshopReviewService
 *
 * @package App\Services\Workshop
 */
class WorkshopReviewService
{
    /** @var WorkshopReviewRepository */
    private WorkshopReviewRepository $reviewRepository;

    /** @var IWorkshopRepository */
    private IWorkshopRepository $workshopRepository;

    /** @var WorkshopBookingRepository */
    private WorkshopBookingRepository $bookingRepository;

    /**
     * WorkshopReviewService constructor.
     *
     * @param WorkshopReviewRepository $reviewRepository
     * @param IWorkshopRepository $workshopRepository
     * @param WorkshopBookingRepository $bookingRepository
     */
    public function __construct(
        WorkshopReviewRepository $reviewRepository,
        IWorkshopRepository $workshopRepository,
        WorkshopBookingRepository $bookingRepository
    ) {
        $this->reviewRepository = $reviewRepository;
        $this->workshopRepository = $workshopRepository;
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * @param  array  $data
     * @return void
     * @throws WorkshopException
     */
    public function submitReview(array $data): void
    {
        $userId       = (int) $data['user_id'];
        $workshopUuid = (string) $data['workshop_uuid'];

        // 1. Resolve Workshop ID from UUID
        $workshop = $this->workshopRepository->findByUuid($workshopUuid, ['id']);
        if (!$workshop) {
            throw new WorkshopException(__('workshop.messages.not_found'));
        }
        $workshopId = (int) $workshop->id;

        // 2. Check if already reviewed
        if ($this->reviewRepository->hasReviewed($userId, $workshopId)) {
            throw new WorkshopException(__('workshop.messages.already_reviewed'));
        }

        // 3. Check if workshop is booked (attended)
        $isBooked = $this->bookingRepository->isWorkshopBookedByUser(
          $workshopId,
          $userId,
        );
        if (!$isBooked) {
            throw new WorkshopException(__('workshop.messages.must_be_booked'));
        }

        // 4. Create review
        $this->reviewRepository->create([
            'uuid'           => Str::uuid()->toString(),
            'user_id'        => $userId,
            'workshop_id'    => $workshopId,
            'enjoyed'        => (isset($data['enjoyed']) && $data['enjoyed'] !== '') ? ($data['enjoyed'] === 'yes' ? 1 : 0) : null,
            'coach_rating'   => $data['coach_rating'],
            'stream_quality' => $data['stream_quality'],
            'created_at'     => now(),
        ]);
    }
}
