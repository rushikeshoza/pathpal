<?php declare(strict_types=1);

namespace App\Services;

use App\DTO\Notification\EmailDTO;
use App\Enums\WorkshopStatusEnum;
use App\Jobs\SendNotificationJob;
use App\Repositories\WorkshopRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Admin workshop mutation actions.
 */
class AdminWorkshopActionService
{
    /**
     * @param WorkshopRepository $workshopRepository Workshop persistence.
     */
    public function __construct(private readonly WorkshopRepository $workshopRepository)
    {
    }

    /**
     * Cancel a workshop by ID.
     */
    public function cancelWorkshop(int $id): bool
    {
        $workshop = $this->workshopRepository->findWithCounts($id);
        if (! $workshop) {
            return false;
        }

        if (! $this->workshopRepository->updateByIdSafe($id, ['status' => WorkshopStatusEnum::Cancelled->value])) {
            return false;
        }

        $emails = $this->workshopRepository->getBookedUserEmails($id);
        if ($emails !== []) {
            $workshopTitle = (string) ($workshop->title ?? '');
            $subject = trans('workshop.emails.cancelled_subject', ['title' => $workshopTitle]);
            $body = trans('workshop.emails.cancelled_body', ['title' => $workshopTitle]);
            SendNotificationJob::dispatch(new EmailDTO($emails, $subject, $body));
        }

        return true;
    }

    /**
     * Delete a workshop by ID.
     */
    public function deleteWorkshop(int $id): bool
    {
        $workshop = $this->workshopRepository->findWithCounts($id);
        if (! $workshop) {
            return false;
        }

        $workshop->delete();

        return true;
    }

    /**
     * Delete a workshop from admin panel with business-rule checks.
     *
     * @return array{ok: bool, message: string}
     */
    public function deleteWorkshopAdmin(int $workshopId): array
    {
        $workshop = $this->workshopRepository->findWithCounts($workshopId);
        if (! $workshop) {
            return [
                'ok' => false,
                'message' => trans('workshop.messages.not_found'),
            ];
        }

        $bookingCount = (int) ($workshop->participant_count ?? 0);
        if ($bookingCount > 0) {
            return [
                'ok' => false,
                'message' => trans('workshop.messages.delete_blocked_has_bookings'),
            ];
        }

        $workshop->delete();

        return [
            'ok' => true,
            'message' => trans('workshop.messages.deleted'),
        ];
    }

    /**
     * Toggle featured status for a workshop.
     */
    public function toggleFeatured(int $id, Carbon $now): bool
    {
        $workshop = $this->workshopRepository->findWithCounts($id);
        if (! $workshop) {
            return false;
        }

        if (! $this->isUpcomingWorkshop($workshop->start_time ?? null, $now)) {
            return false;
        }

        $makeFeatured = ! $workshop->is_featured;

        DB::transaction(function () use ($workshop, $makeFeatured) {
            $this->workshopRepository->clearFeatured();
            $this->workshopRepository->updateFeatured($workshop->id, $makeFeatured);
        });

        return true;
    }

    /**
     * Whether the workshop start time is still in the future.
     */
    private function isUpcomingWorkshop(mixed $startTime, Carbon $now): bool
    {
        return $startTime !== null
            && method_exists($startTime, 'gt')
            && $startTime->gt($now);
    }
}

