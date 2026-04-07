<?php declare(strict_types=1);

namespace App\Services;

use App\Enums\WorkshopStatusEnum;
use App\Exceptions\ZoomServiceException;
use App\Repositories\WorkshopRepository;
use App\Repositories\TimezoneRepository;
use App\Services\Zoom\ZoomMeetingService;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Creates workshops in admin context (assets + optional Zoom meeting).
 */
class AdminWorkshopCreationService
{
    private const UTC_TIMEZONE_CONFIG = 'app.defaults.utc_timezone';

    public function __construct(
        private readonly WorkshopRepository $workshopRepository,
        private readonly TimezoneRepository $timezoneRepository,
        private readonly WorkshopAdminSupport $workshopAdminSupport,
        private readonly ZoomMeetingService $zoomMeetingService,
    ) {
    }

    /**
     * Create and persist a workshop, uploading assets and creating Zoom meetings as needed.
     *
     * @throws ZoomServiceException
     */
    public function createWorkshop(array $data, ?UploadedFile $workshopImage, ?UploadedFile $preRecordedVideo): object
    {
        $workshopUuid = (string) Str::uuid();
        $utcTimezone = (string) config(self::UTC_TIMEZONE_CONFIG, 'UTC');
        $dbDatetimeFormat = $this->workshopAdminSupport->getDbDatetimeFormat();
        $localDatetimeFormat = $this->workshopAdminSupport->getLocalDatetimeFormat();
        $timezoneId = (int) ($data['timezone_id'] ?? 0);
        $timezone = $this->timezoneRepository->findNameById($timezoneId) ?? $utcTimezone;
        $startLocal = Carbon::createFromFormat(
            $localDatetimeFormat,
            $data['workshop_date'] . ' ' . $data['start_time'],
            $timezone
        );
        $endLocal = Carbon::createFromFormat(
            $localDatetimeFormat,
            $data['workshop_date'] . ' ' . $data['end_time'],
            $timezone
        );

        $durationMinutes = (int) ($data['duration_minutes'] ?? $startLocal->diffInMinutes($endLocal));
        $startUtc = $startLocal->copy()->setTimezone($utcTimezone);
        $endUtc = $endLocal->copy()->setTimezone($utcTimezone);
        $meeting = $this->createZoomMeetingIfNeeded($data, $preRecordedVideo, $startLocal, $durationMinutes, $timezone);

        $imagePath = $this->workshopAdminSupport->uploadFile(
            $workshopImage,
            $this->workshopAdminSupport->buildWorkshopPath(
                (string) config('workshop.uploads.image_path'),
                $workshopUuid
            )
        );
        $videoPath = $this->workshopAdminSupport->uploadFile(
            $preRecordedVideo,
            $this->workshopAdminSupport->buildWorkshopPath(
                (string) config('workshop.uploads.video_path'),
                $workshopUuid
            )
        );

        $payload = [
            'uuid' => $workshopUuid,
            'title' => $data['title'],
            'description' => $data['description'],
            'category_id' => $data['category_id'],
            'coach_id' => $data['coach_id'],
            'workshop_fee' => $data['workshop_fee'] ?? null,
            'start_time' => $startUtc->format($dbDatetimeFormat),
            'end_time' => $endUtc->format($dbDatetimeFormat),
            'timezone' => $timezone,
            'timezone_id' => $timezoneId,
            'duration_minutes' => $durationMinutes,
            'max_capacity' => $data['max_capacity'],
            'available_slots' => $data['max_capacity'],
            'workshop_image_path' => $imagePath,
            'pre_recorded_video_path' => $videoPath,
            'zoom_meeting_id' => $meeting['id'] ?? null,
            'zoom_join_url' => $meeting['join_url'] ?? null,
            'zoom_host_url' => $meeting['start_url'] ?? null,
            'zoom_password' => $meeting['password'] ?? null,
            'recording_uploaded_at' => $preRecordedVideo !== null
                ? $this->workshopAdminSupport->currentUtcTimestamp()
                : null,
            'status' => WorkshopStatusEnum::Published->value,
        ];

        return $this->workshopRepository->create($payload);
    }

    /**
     * @return array<string, mixed>|null
     *
     * @throws ZoomServiceException
     */
    private function createZoomMeetingIfNeeded(
        array $data,
        ?UploadedFile $preRecordedVideo,
        Carbon $startLocal,
        int $durationMinutes,
        string $timezone
    ): ?array {
        if ($preRecordedVideo !== null) {
            return null;
        }

        $meetingPayload = [
            'topic' => $data['title'],
            'type' => 2,
            'start_time' => $startLocal->toIso8601String(),
            'duration' => $durationMinutes,
            'timezone' => $timezone,
            'settings' => [
                'auto_recording' => 'cloud',
            ],
        ];

        $this->zoomMeetingService->assertConnectivity();

        return $this->zoomMeetingService->createMeeting($meetingPayload);
    }
}
