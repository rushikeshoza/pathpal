<?php declare(strict_types=1);
// app/Http/Controllers/Web/ZoomWebhookController.php

namespace App\Http\Controllers\Web;

use App\Contracts\Frontend\IWorkshopRepository;
use App\Http\Controllers\Controller;
use App\Services\Workshop\WorkshopAttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class ZoomWebhookController
 *
 * Handles incoming Zoom webhook events.
 *
 * @package App\Http\Controllers\Web
 */
class ZoomWebhookController extends Controller
{
    /**
     * @var IWorkshopRepository
     */
    private IWorkshopRepository $workshopRepository;

    /**
     * @var WorkshopAttendanceService
     */
    private WorkshopAttendanceService $attendanceService;

    /**
     * ZoomWebhookController constructor.
     *
     * @param  IWorkshopRepository       $workshopRepository
     * @param  WorkshopAttendanceService $attendanceService
     */
    public function __construct(
        IWorkshopRepository       $workshopRepository,
        WorkshopAttendanceService $attendanceService
    ) {
        $this->workshopRepository = $workshopRepository;
        $this->attendanceService  = $attendanceService;
    }


    /**
     * Handle incoming Zoom webhook event.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function handle(Request $request): JsonResponse
    {
        $payload   = $request->getContent();
        Log::info(json_encode($payload));
        $event     = $request->input('event', '');
        $timestamp = $request->header('x-zm-request-timestamp', '');
        $signature = $request->header('x-zm-signature', '');

        // Handle Zoom endpoint URL validation challenge
        if ($event === 'endpoint.url_validation') {
            return $this->handleUrlValidation($request);
        }

        // Verify HMAC-SHA256 signature
        if (!$this->verifySignature($timestamp, $payload, $signature)) {
            Log::warning('[ZoomWebhook] Invalid signature.');
            return response()->json(['error' => 'Invalid signature'], 403);
        }
        Log::info("After Verifying Signature");
        try {
            if ($event === 'meeting.ended') {
                $this->handleMeetingEnded($request);
                Log::info("Inside handleMeetingEnded");
            }
        } catch (Throwable $th) {
            Log::error('[ZoomWebhook] Error processing event: ' . $th->getMessage());
            return response()->json(['error' => 'Processing failed'], 500);
        }

        return response()->json(['status' => 'ok'], 200);
    }

    /**
     * Respond to Zoom URL validation challenge.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    private function handleUrlValidation(Request $request): JsonResponse
    {
        $plainToken = (string)$request->input('payload.plainToken', '');
        $secret     = (string)config('services.zoom.webhook_secret');
        $hash       = hash_hmac('sha256', $plainToken, $secret);

        return response()->json([
            'plainToken'     => $plainToken,
            'encryptedToken' => $hash,
        ], 200);
    }

    /**
     * Handle meeting.ended event: send review emails to users who left early.
     *
     * @param  Request  $request
     * @return void
     */
    private function handleMeetingEnded(Request $request): void
    {
        $zoomMeetingId = (string)$request->input('payload.object.id', '');

        if (empty($zoomMeetingId)) {
            Log::warning('[ZoomWebhook] meeting.ended received without meeting ID.');
            return;
        }

        $workshop = $this->workshopRepository->findByZoomMeetingId($zoomMeetingId);

        if (!$workshop) {
            Log::info('[ZoomWebhook] No workshop found for Zoom meeting ID: ' . $zoomMeetingId);
            return;
        }

        Log::info('[ZoomWebhook] meeting.ended for workshop ID: ' . $workshop->id);

        $this->attendanceService->markWorkshopAsCompleted((int)$workshop->id);
        $this->attendanceService->sendCompletionEmailsForWorkshop((int)$workshop->id);
    }


    /**
     * Verify Zoom webhook HMAC-SHA256 signature.
     *
     * @param  string  $timestamp
     * @param  string  $payload
     * @param  string  $signature
     * @return bool
     */
    private function verifySignature(string $timestamp, string $payload, string $signature): bool
    {
        $secret  = (string)config('services.zoom.webhook_secret');
        $message = "v0:{$timestamp}:{$payload}";
        $hash    = 'v0=' . hash_hmac('sha256', $message, $secret);

        return hash_equals($hash, $signature);
    }
}
