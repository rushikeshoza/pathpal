<?php declare(strict_types=1);
// app/Http/Controllers/Web/WorkshopMeetingController.php

namespace App\Http\Controllers\Web;

use App\Services\Workshop\WorkshopMeetingService;
use App\Services\Workshop\WorkshopAttendanceService;
use App\Exceptions\WorkshopException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class WorkshopMeetingController
 *
 * Handles workshop meeting join, session management, and leave logic.
 *
 * @package App\Http\Controllers\Web
 */
class WorkshopMeetingController extends FrontendBaseController
{
    /**
     * @var WorkshopMeetingService
     */
    private WorkshopMeetingService $meetingService;

    /**
     * @var WorkshopAttendanceService
     */
    private WorkshopAttendanceService $attendanceService;

    /**
     * WorkshopMeetingController constructor.
     *
     * @param  WorkshopMeetingService $meetingService
     * @param  WorkshopAttendanceService $attendanceService
     */
    public function __construct(
        WorkshopMeetingService $meetingService,
        WorkshopAttendanceService $attendanceService
    ) {
        $this->meetingService = $meetingService;
        $this->attendanceService = $attendanceService;
    }

    /**
     * Join a workshop meeting.
     *
     * @param  string  $uuid
     * @return View|RedirectResponse
     */
    public function join(Request $request, string $uuid): View|RedirectResponse
    {
        try {
            $userId = (int)auth()->id();
            // Just verify access before showing the meeting page
            $meetingData = $this->meetingService->getMeetingAccess($userId, $uuid);

            $workshop = $this->meetingService->getWorkshopByUuid($uuid);

            $returnUrl = $request->query('return_url') ?? url()->previous();
            if ($returnUrl === url()->current() || str_contains($returnUrl, '/join')) {
                $returnUrl = route($this->frontendRoutePrefix . 'workshops.index');
            }

            return view($this->frontendViewPrefix . 'workshop.meeting', [
                'uuid' => $uuid,
                'workshop' => $workshop,
                'videoUrl' => $meetingData->videoUrl,
                'returnUrl' => $returnUrl,
                'customLayout' => true,
            ]);
        } catch (WorkshopException $e) {
            return redirect()
                ->back()
                ->with(['error' => $e->getMessage(), 'auto_dismiss' => true]);
        } catch (Throwable $th) {
            Log::error('Workshop join error: ' . $th->getMessage());
            return redirect()
                ->route($this->frontendRoutePrefix . 'workshops.index')
                ->with(['error' => __('workshop.messages.not_found'), 'auto_dismiss' => true]);
        }
    }

    /**
     * Get secure Zoom meeting access payload via POST.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function joinSession(Request $request): JsonResponse
    {
        try {
            $uuid = (string)$request->input('uuid');
            if (!$uuid) {
                return $this->sendResponse([
                    'success' => false,
                    'message' => __('workshop.messages.uuid_required')
                ], 200, 400);
            }

            $userId = (int)auth()->id();
            $meetingData = $this->meetingService->getMeetingAccess($userId, $uuid);

            return $this->sendResponse([
                'success' => true,
                'message' => __('workshop.messages.join_payload_generated'),
                'data' => $meetingData->toArray(),
            ]);
        } catch (WorkshopException $e) {
            return $this->sendResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 200, 403);
        } catch (Throwable $th) {
            Log::error('Workshop join session error: ' . $th->getMessage());
            return $this->sendResponse([
                'success' => false,
                'message' => __('workshop.messages.session_join_error')
            ], 200, 500);
        }
    }

    /**
     * Log user leaving the workshop session.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function leaveSession(Request $request): JsonResponse
    {
        try {
            $uuid = (string)$request->input('uuid');
            if (!$uuid) {
                return $this->sendResponse([
                    'success' => false,
                    'message' => __('workshop.messages.uuid_required')
                ], 200, 400);
            }

            $userId = (int)auth()->id();
            $status = (string)$request->input('zoom_meeting_status'); // LEFT, EXITED, COMPLETED
            Log::info(['Meeting leaveSession:', $status, $uuid]);

            if ($userId) {
                $this->attendanceService->logLeaveAndNotify($userId, $uuid, $status);
            }

            return $this->sendResponse([
                'success' => true,
                'message' => __('workshop.messages.leave_logged')
            ]);
        } catch (Throwable $th) {
            Log::error('Workshop leave session error: ' . $th->getMessage());
            return $this->sendResponse([
                'success' => false,
                'message' => __('workshop.messages.leave_log_error')
            ], 200, 500);
        }
    }
}
