<?php declare(strict_types=1);
// app/Services/Workshop/WorkshopMeetingService.php

namespace App\Services\Workshop;

use App\DTO\Frontend\WorkshopMeetingDTO;
use App\Enums\DatabaseWorkshopBookingStatusEnum;
use App\Enums\WorkshopBookingStatusEnum;
use App\Exceptions\WorkshopException;
use App\Models\User;
use App\Repositories\Frontend\WorkshopBookingRepository;
use App\Contracts\Frontend\IWorkshopRepository;
use App\Services\WorkshopAdminSupport;
use App\Services\Zoom\ZoomSignatureService;
use Carbon\Carbon;

/**
 * Class WorkshopMeetingService
 *
 * Service for managing workshop meeting access and preparation.
 *
 * @package App\Services\Workshop
 */
class WorkshopMeetingService
{
    /**
     * WorkshopMeetingService constructor.
     */
    public function __construct(
        private readonly IWorkshopRepository $workshopRepository,
        private readonly WorkshopBookingRepository $bookingRepository,
        private readonly ZoomSignatureService $signatureService,
        private readonly WorkshopAttendanceService $attendanceService,
        private readonly WorkshopAdminSupport $workshopAdminSupport
    ) {
    }

    /**
     * Get meeting access data for a user and workshop.
     *
     * @param  int     $userId
     * @param  string  $uuid
     * @return WorkshopMeetingDTO
     * @throws WorkshopMeetingException
     */
    public function getMeetingAccess(int $userId, string $uuid): WorkshopMeetingDTO
    {
        $workshop = $this->workshopRepository->findByUuid($uuid);
        if (!$workshop) {
            throw new WorkshopException(__('workshop.messages.not_found'));
        }
        // 1. Validate Booking
        if (!$this->bookingRepository->isWorkshopBookedByUser((int)$workshop->id, $userId)) {
            throw new WorkshopException(__('workshop.messages.not_authorized_to_join'));
        }

        // 2. Validate Timing & Expiry
        $now = now();
        $startTime = Carbon::parse($workshop->start_time);
        $endTime = Carbon::parse($workshop->end_time);
        $joinThreshold = (clone $startTime)->subMinutes(10);

        if ($now->gt($endTime)) {
            throw new WorkshopException(__('workshop.messages.join_time_invalid'));
        }

        if (!$now->between($joinThreshold, $endTime)) {
            throw new WorkshopException(__('workshop.messages.join_window_restriction'));
        }

        $videoUrl = null;
        if (!empty($workshop->pre_recorded_video_path)) {
            $videoUrl = $this->workshopAdminSupport->getStoredFileUrl($workshop->pre_recorded_video_path);
        }

        if (!$videoUrl && empty($workshop->zoom_meeting_id)) {
            throw new WorkshopException(__('workshop.messages.zoom_not_configured'));
        }

        // 3. Log Attendance (Join)
        $this->attendanceService->logJoin($userId, (int)$workshop->id);

        // 4. Prepare Signature & DTO
        $user = User::find($userId);
        $userName = $user ? $user->first_name . ' ' . $user->last_name : 'Participant';
        $userEmail = $user ? $user->email : '';

        $signature = '';
        if (!$videoUrl && !empty($workshop->zoom_meeting_id)) {
            $signature = $this->signatureService->generateSignature(
                (string)$workshop->zoom_meeting_id,
                0 // Participant role
            );
        }

        return new WorkshopMeetingDTO(
            signature: $signature,
            meetingNumber: (string)($workshop->zoom_meeting_id ?? ''),
            sdkKey: (string)config('services.zoom.sdk_key'),
            userName: $userName,
            userEmail: $userEmail,
            password: (string)($workshop->zoom_password ?? ''),
            workshopTitle: (string)$workshop->title,
            videoUrl: $videoUrl
        );
    }

    /**
     * @param  string  $uuid
     * @return \App\Models\Workshop|null
     */
    public function getWorkshopByUuid(string $uuid): ?\App\Models\Workshop
    {
        return $this->workshopRepository->findByUuid($uuid);
    }
}
