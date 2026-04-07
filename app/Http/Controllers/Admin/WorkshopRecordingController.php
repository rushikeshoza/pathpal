<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Workshop\WorkshopRecordingMultipartCompleteRequest;
use App\Http\Requests\Workshop\WorkshopRecordingMultipartInitiateRequest;
use App\Http\Requests\Workshop\WorkshopRecordingUploadRequest;
use App\Services\AdminWorkshopRecordingService;
use App\Services\AdminWorkshopService;
use App\Services\WorkshopAdminSupport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class WorkshopRecordingController extends AdminBaseController
{
    /**
     * WorkshopRecordingController constructor.
     *
     * @param AdminWorkshopService $adminWorkshopService The workshop service instance.
     * @param AdminWorkshopRecordingService $adminWorkshopRecordingService Recording uploads and multipart S3.
     * @param WorkshopAdminSupport $workshopAdminSupport Shared disk/path helpers for admin flows.
     */
    public function __construct(
        private readonly AdminWorkshopService $adminWorkshopService,
        private readonly AdminWorkshopRecordingService $adminWorkshopRecordingService,
        private readonly WorkshopAdminSupport $workshopAdminSupport
    ) {
        $this->moduleName = 'workshop';
    }

    /**
     * Upload workshop recording after completion.
     *
     * @param WorkshopRecordingUploadRequest $request The upload request.
     * @param int $workshopId The workshop ID.
     * @return RedirectResponse|JsonResponse
     */
    public function uploadRecording(
        WorkshopRecordingUploadRequest $request,
        int $workshopId
    ): RedirectResponse|JsonResponse {
        $expectsJson = $request->expectsJson();
        $adminEmail = (string) (auth('admin')->user()?->email ?? '');
        $statusCode = 200;
        $message = '';
        $response = null;

        try {
            $updated = $this->adminWorkshopRecordingService->uploadRecording(
                $workshopId,
                $request->file('recording_file'),
                $adminEmail
            );
        } catch (Throwable $throwable) {
            Log::error('Workshop recording upload failed.', [
                'workshop_id' => $workshopId,
                'admin_id' => auth('admin')->id(),
                'admin_email' => $adminEmail,
                'message' => $throwable->getMessage(),
                'exception' => $throwable,
            ]);

            $message = trans('workshop.messages.recording_upload_failed_generic');
            if ($expectsJson) {
                $response = response()->json(['message' => $message], 500);
            } else {
                $response = $this->redirectBackWithError($message);
            }
        }
        if ($response === null) {
            if (! $updated) {
                $statusCode = 422;
                $message = trans('workshop.messages.recording_upload_not_allowed');
            } elseif ($expectsJson) {
                $message = trans('workshop.messages.recording_uploaded');
            } else {
                $message = trans('workshop.messages.recording_upload_started');
            }

            if ($expectsJson) {
                $response = response()->json(['message' => $message], $statusCode);
            } elseif ($statusCode === 422) {
                $response = $this->redirectBackWithError($message);
            } else {
                $response = $this->redirectBackWithSuccess($message);
            }
        }

        return $response;
    }

    /**
     * Show workshop recording upload form.
     *
     * @param Request $request The incoming request.
     * @param int $workshopId The workshop ID.
     * @return View|RedirectResponse
     */
    public function recording(Request $request, int $workshopId): View|RedirectResponse
    {
        $workshop = $this->adminWorkshopService->findWorkshop($workshopId);

        if ($workshop === null) {
            return $this->redirectToRouteWithError('admin.workshops.index', trans('workshop.messages.not_found'));
        }

        $canUpload = $this->adminWorkshopRecordingService->canUploadRecording($workshop);
        $recordingUrl = $this->workshopAdminSupport->getStoredFileUrl($workshop->recording_video_path);

        return view('admin.workshop.recording', compact('workshop', 'canUpload', 'recordingUrl'));
    }

    /**
     * Initiate multipart recording upload and return signed part URLs.
     *
     * @param WorkshopRecordingMultipartInitiateRequest $request Validated multipart initiate payload.
     * @param int $workshopId The workshop ID.
     * @return JsonResponse
     */
    public function initiateRecordingUpload(
        WorkshopRecordingMultipartInitiateRequest $request,
        int $workshopId
    ): JsonResponse {
        $validated = $request->validated();
        try {
            $payload = $this->adminWorkshopRecordingService->initiateRecordingMultipartUpload(
                $workshopId,
                (string) $validated['file_name'],
                (string) ($validated['content_type'] ?? ''),
                (int) $validated['file_size']
            );
        } catch (Throwable $throwable) {
            Log::error('Workshop recording multipart initiation failed.', [
                'workshop_id' => $workshopId,
                'admin_id' => auth('admin')->id(),
                'admin_email' => auth('admin')->user()?->email,
                'file_name' => (string) $validated['file_name'],
                'file_size' => (int) $validated['file_size'],
                'message' => $throwable->getMessage(),
                'exception' => $throwable,
            ]);

            return response()->json([
                'message' => trans('workshop.messages.recording_upload_failed_generic'),
            ], 500);
        }

        if ($payload === null) {
            return response()->json([
                'message' => trans('workshop.messages.recording_upload_not_allowed'),
            ], 422);
        }

        return response()->json($payload);
    }

    /**
     * Complete multipart recording upload and persist metadata.
     *
     * @param WorkshopRecordingMultipartCompleteRequest $request Validated multipart complete payload.
     * @param int $workshopId The workshop ID.
     * @return JsonResponse
     */
    public function completeRecordingUpload(
        WorkshopRecordingMultipartCompleteRequest $request,
        int $workshopId
    ): JsonResponse {
        $validated = $request->validated();

        $adminEmail = (string) (auth('admin')->user()?->email ?? '');
        try {
            $completed = $this->adminWorkshopRecordingService->completeRecordingMultipartUpload(
                $workshopId,
                (string) $validated['upload_id'],
                (string) $validated['key'],
                (array) $validated['parts'],
                $adminEmail
            );
        } catch (Throwable $throwable) {
            Log::error('Workshop recording multipart completion failed.', [
                'workshop_id' => $workshopId,
                'admin_id' => auth('admin')->id(),
                'admin_email' => $adminEmail,
                'upload_id' => (string) $validated['upload_id'],
                'key' => (string) $validated['key'],
                'parts_count' => count((array) $validated['parts']),
                'message' => $throwable->getMessage(),
                'exception' => $throwable,
            ]);

            return response()->json([
                'message' => trans('workshop.messages.recording_upload_failed_generic'),
            ], 500);
        }

        if (! $completed) {
            return response()->json([
                'message' => trans('workshop.messages.recording_upload_not_allowed'),
            ], 422);
        }

        return response()->json([
            'message' => trans('workshop.messages.recording_uploaded'),
        ]);
    }
}

