<?php declare(strict_types=1);

namespace App\Services;

use App\Contracts\IAdminWorkshopUpdateService;
use App\Repositories\WorkshopRepository;
use App\Repositories\TimezoneRepository;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;

/**
 * Handles admin workshop update logic, including datetime conversion and optional asset uploads.
 */
class AdminWorkshopUpdateService implements IAdminWorkshopUpdateService
{
    private const UTC_TIMEZONE_CONFIG = 'app.defaults.utc_timezone';

    public function __construct(
        private readonly WorkshopRepository $workshopRepository,
        private readonly TimezoneRepository $timezoneRepository,
        private readonly WorkshopAdminSupport $workshopAdminSupport
    ) {
    }

    /**
     * Update workshop details and upload assets when provided.
     */
    public function updateWorkshop(
        int $id,
        array $data,
        ?UploadedFile $workshopImage,
        ?UploadedFile $preRecordedVideo
    ): bool {
        $workshop = $this->workshopRepository->findWithCounts($id);
        if ($workshop === null) {
            return false;
        }

        $startUtc = $this->toUtcWorkshopDatetime($data, 'start_time');
        $endUtc = $this->toUtcWorkshopDatetime($data, 'end_time');
        $durationMinutes = (int) ($data['duration_minutes'] ?? $startUtc->diffInMinutes($endUtc));

        $imagePath = $this->resolveWorkshopImagePath($workshop, $workshopImage);
        $videoPath = $this->resolvePreRecordedVideoPath($workshop, $preRecordedVideo);
        $payload = $this->buildWorkshopUpdatePayload(
            $workshop,
            $data,
            $startUtc,
            $endUtc,
            $durationMinutes,
            $imagePath,
            $videoPath
        );

        return $this->workshopRepository->updateByIdSafe($id, $payload);
    }

    /**
     * Build update payload for workshop persistence.
     *
     * @return array<string, mixed>
     */
    private function buildWorkshopUpdatePayload(
        object $workshop,
        array $data,
        Carbon $startUtc,
        Carbon $endUtc,
        int $durationMinutes,
        ?string $imagePath,
        ?string $videoPath
    ): array {
        $dbDatetimeFormat = $this->workshopAdminSupport->getDbDatetimeFormat();
        $timezone = $this->resolveTimezone($data);
        $capacity = (int) ($data['max_capacity'] ?? 0);
        $participantCount = (int) ($workshop->participant_count ?? 0);

        return [
            'title' => $data['title'],
            'description' => $data['description'],
            'category_id' => $data['category_id'],
            'coach_id' => $data['coach_id'],
            'workshop_fee' => $data['workshop_fee'] ?? null,
            'start_time' => $startUtc->format($dbDatetimeFormat),
            'end_time' => $endUtc->format($dbDatetimeFormat),
            'timezone' => $timezone,
            'timezone_id' => $this->resolveTimezoneId($data),
            'duration_minutes' => $durationMinutes,
            'max_capacity' => $capacity,
            'available_slots' => max(0, $capacity - $participantCount),
            'workshop_image_path' => $imagePath,
            'pre_recorded_video_path' => $videoPath,
        ];
    }

    /**
     * Convert workshop local date/time input to UTC Carbon instance.
     */
    private function toUtcWorkshopDatetime(array $data, string $timeKey): Carbon
    {
        $timezone = $this->resolveTimezone($data);
        $localDatetimeFormat = $this->workshopAdminSupport->getLocalDatetimeFormat();
        $localDatetime = Carbon::createFromFormat(
            $localDatetimeFormat,
            (string) $data['workshop_date'] . ' ' . (string) $data[$timeKey],
            $timezone
        );

        return $localDatetime->setTimezone($this->resolveUtcTimezone());
    }

    /**
     * Resolve workshop image path, preserving existing image when no new file is provided.
     */
    private function resolveWorkshopImagePath(object $workshop, ?UploadedFile $workshopImage): ?string
    {
        if (! $workshopImage instanceof UploadedFile) {
            return $workshop->workshop_image_path;
        }

        return $this->workshopAdminSupport->uploadFile(
            $workshopImage,
            $this->workshopAdminSupport->buildWorkshopPath(
                (string) config('workshop.uploads.image_path'),
                (string) $workshop->uuid
            )
        );
    }

    /**
     * Resolve pre-recorded video path, preserving existing path when no new file is provided.
     */
    private function resolvePreRecordedVideoPath(object $workshop, ?UploadedFile $preRecordedVideo): ?string
    {
        if (! $preRecordedVideo instanceof UploadedFile) {
            return $workshop->pre_recorded_video_path;
        }

        return $this->workshopAdminSupport->uploadFile(
            $preRecordedVideo,
            $this->workshopAdminSupport->buildWorkshopPath(
                (string) config('workshop.uploads.video_path'),
                (string) $workshop->uuid
            )
        );
    }

    /**
     * Resolve workshop timezone from payload or fallback.
     */
    private function resolveTimezone(array $data): string
    {
        $timezoneId = $this->resolveTimezoneId($data);
        $utc = $this->resolveUtcTimezone();

        return $this->timezoneRepository->findNameById($timezoneId) ?? $utc;
    }

    /**
     * @param array $data
     * @return int
     */
    private function resolveTimezoneId(array $data): int
    {
        return (int) ($data['timezone_id'] ?? 0);
    }

    /**
     * Resolve configured UTC timezone fallback.
     */
    private function resolveUtcTimezone(): string
    {
        return (string) config(self::UTC_TIMEZONE_CONFIG, 'UTC');
    }
}
