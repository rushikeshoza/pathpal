<?php declare(strict_types=1);
// app/Services/Workshop/WorkshopAttendanceService.php

namespace App\Services\Workshop;

use App\Models\WorkshopAttendance;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopBooking;
use App\Contracts\Frontend\IWorkshopRepository;
use App\Services\EmailTemplateService;
use App\Services\Notification\EmailNotificationDispatchService;
use App\DTO\Notification\EmailDTO;
use App\Enums\DatabaseWorkshopBookingStatusEnum;
use App\Enums\WorkshopStatusEnum;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Throwable;

/**
 * Class WorkshopAttendanceService
 *
 * Service for tracking workshop attendance.
 *
 * @package App\Services\Workshop
 */
class WorkshopAttendanceService
{
    /**
     * WorkshopAttendanceService constructor.
     *
     * @param  IWorkshopRepository  $workshopRepository
     * @param  EmailTemplateService $emailTemplateService
     * @param  EmailNotificationDispatchService $emailNotificationDispatchService
     */
    public function __construct(
        private IWorkshopRepository $workshopRepository,
        private EmailTemplateService $emailTemplateService,
        private EmailNotificationDispatchService $emailNotificationDispatchService
    ) {
    }

    /**
     * Log a user joining a workshop.
     *
     * @param  int  $userId
     * @param  int  $workshopId
     * @return void
     */
    public function logJoin(int $userId, int $workshopId): void
    {
        WorkshopAttendance::create([
            'user_id' => $userId,
            'workshop_id' => $workshopId,
            'joined_at' => now(),
        ]);

        // Reset status when re-joining
        WorkshopBooking::where('user_id', $userId)
            ->where('workshop_id', $workshopId)
            ->update([
                'zoom_meeting_status' => null,
            ]);
    }

    /**
     * Log a user leaving a workshop (optional, can be called via AJAX).
     *
     * @param  int  $userId
     * @param  int   $workshopId
     * @param  string  $status
     * @return void
     */
    public function logLeave(int $userId, int $workshopId, string $status = 'COMPLETED'): void
    {
        $attendance = WorkshopAttendance::where('user_id', $userId)
            ->where('workshop_id', $workshopId)
            ->whereNull('left_at')
            ->latest()
            ->first();

        if ($attendance) {
            $leftAt = now();
            $duration = (int)abs($leftAt->diffInSeconds($attendance->joined_at));

            $attendance->update([
                'left_at' => $leftAt,
                'duration_seconds' => $duration,
            ]);

            // Update booking status to ATTENDED
            WorkshopBooking::where('user_id', $userId)
                ->where('workshop_id', $workshopId)
                ->whereIn('status', [
                    DatabaseWorkshopBookingStatusEnum::BOOKED->value,
                    DatabaseWorkshopBookingStatusEnum::COMPLETED->value,
                ])
                ->update([
                    'status' => DatabaseWorkshopBookingStatusEnum::COMPLETED->value,
                    'zoom_meeting_status' => $status,
                ]);
        }
    }

    /**
     * Log a user leaving a workshop by its UUID and trigger notifications if needed.
     *
     * @param  int     $userId
     * @param  string  $uuid
     * @param  string  $status
     * @return void
     */
    public function logLeaveAndNotify(int $userId, string $uuid, string $status = 'COMPLETED'): void
    {
        try {
            $workshop = $this->workshopRepository->findByUuid($uuid, ['id', 'title', 'uuid']);
            if (!$workshop) {
                return;
            }

            $this->logLeave($userId, (int)$workshop->id, $status);
        } catch (Throwable $th) {
            Log::error('WorkshopAttendanceService::logLeaveAndNotify error: ' . $th->getMessage());
        }
    }

    /**
     * Mark a workshop as completed.
     *
     * @param  int  $workshopId
     * @return void
     */
    public function markWorkshopAsCompleted(int $workshopId): void
    {
        try {
            Workshop::where('id', $workshopId)
                ->where('status', WorkshopStatusEnum::Published->value)
                ->update([
                    'status' => WorkshopStatusEnum::Completed->value
                ]);

            Log::info("Workshop [{$workshopId}] marked as COMPLETED.");
        } catch (Throwable $th) {
            Log::error('WorkshopAttendanceService::markWorkshopAsCompleted error: ' . $th->getMessage());
        }
    }

    /**
     * Send immediate review email to user.
     *
     * @param int $workshopId
     * @param int $userId
     */
    private function sendImmediateReviewEmail(int $workshopId, int $userId): void
    {
        try {
            $user = User::find($userId);
            $workshop = Workshop::find($workshopId);
            $template = $this->emailTemplateService->findByEmailType('workshop_completion_review');

            if ($user && $workshop && $template) {
                $reviewUrl = route('frontend.workshops.detail', ['uuid' => $workshop->uuid, 'show_review' => 1]);
                $html = $template->body;
                $html = str_replace(
                    ['{{workshop_topic}}', '{{user_name}}', '{{review_url}}'],
                    [$workshop->title, $user->first_name ?? 'there', $reviewUrl],
                    $html
                );

                $content = view('frontend.emails.front-email-body', [
                    'content' => $html,
                    'subject' => $template->subject ?? 'Workshop completed'
                ])->render();

                $emailDTO = new EmailDTO(
                    [$user->email],
                    $template->subject ?? 'Workshop completed — here’s what’s next',
                    $content
                );

                $this->emailNotificationDispatchService->send($emailDTO);
            }
        } catch (Throwable $th) {
            Log::error('WorkshopAttendanceService::sendImmediateReviewEmail error: ' . $th->getMessage());
        }
    }

    /**
     * Send bulk review emails to all participants who haven't received it yet.
     * Called by the Zoom webhook when meeting.ended is received.
     *
     * @param  int  $workshopId
     * @return void
     */
    public function sendCompletionEmailsForWorkshop(int $workshopId): void
    {
        try {
            $bookings = WorkshopBooking::where('workshop_id', $workshopId)
                ->where('zoom_meeting_status', 'LEFT')
                ->whereNull('review_email_sent_at')
                ->get();

            foreach ($bookings as $booking) {
                $this->sendImmediateReviewEmail($workshopId, $booking->user_id);
                $booking->update([
                    'review_email_sent_at' => now(),
                ]);
            }
        } catch (Throwable $th) {
            Log::error('WorkshopAttendanceService::sendCompletionEmailsForWorkshop error: ' . $th->getMessage());
        }
    }
}
