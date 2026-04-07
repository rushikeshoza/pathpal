<?php declare(strict_types=1);

// app/Services/AffirmationSlot/AffirmationSlotZoomService.php

namespace App\Services\AffirmationSlot;

use App\Exceptions\ZoomServiceException;
use App\Models\Affirmation;
use App\Repositories\AffirmationRepository;
use App\Services\Zoom\ZoomMeetingService;
use Illuminate\Support\Carbon;

/**
 * Zoom meeting creation + slot-specific payload mapping.
 */
class AffirmationSlotZoomService
{
    private const DEFAULT_ZOOM_DURATION_MINUTES = 30;

    private const DEFAULT_ZOOM_START_OFFSET_MINUTES = 15;

    /**
     * @param ZoomMeetingService      $zoomMeetingService
     * @param AffirmationRepository   $affirmationRepository
     */
    public function __construct(
        protected ZoomMeetingService $zoomMeetingService,
        protected AffirmationRepository $affirmationRepository,
    ) {
    }

    /**
     * Same Zoom payload as {@see \App\Services\AdminWorkshopCreationService::createZoomMeetingIfNeeded};
     * maps API fields to storage.
     *
     * @param array<string, mixed> $input
     *
     * @return array{
     *     join_url: string,
     *     meeting_id: string|null,
     *     host_url: string|null,
     *     password: string|null
     * }
     *
     * @throws ZoomServiceException
     */
    public function generateZoomMeetingResult(array $input): array
    {
        $timezone = $this->resolveZoomTimezone($input);
        $startLocal = $this->resolveZoomStartLocal($input, $timezone);
        $durationMinutes = $this->resolveZoomDurationMinutes($input, $startLocal);
        $topic = $this->resolveZoomTopic($input);
        $meetingPayload = [
            'topic' => $topic,
            'type' => 2,
            'start_time' => $startLocal->toIso8601String(),
            'duration' => $durationMinutes,
            'timezone' => $timezone,
            'settings' => [
                'auto_recording' => 'cloud',
            ],
        ];
        $this->zoomMeetingService->assertConnectivity();
        $meeting = $this->zoomMeetingService->createMeeting($meetingPayload);
        $joinUrl = isset($meeting['join_url']) ? trim((string) $meeting['join_url']) : '';
        if ($joinUrl === '') {
            throw new ZoomServiceException(trans('workshop.messages.zoom_create_failed'));
        }

        $meetingIdRaw = isset($meeting['id']) ? trim((string) $meeting['id']) : '';
        $meetingId = $meetingIdRaw === '' ? null : $meetingIdRaw;
        $hostUrlRaw = isset($meeting['start_url']) ? trim((string) $meeting['start_url']) : '';
        $hostUrl = $hostUrlRaw === '' ? null : $hostUrlRaw;
        $passwordRaw = isset($meeting['password']) ? trim((string) $meeting['password']) : '';
        $password = $passwordRaw === '' ? null : $this->truncateZoomPassword($passwordRaw);

        return [
            'join_url' => $joinUrl,
            'meeting_id' => $meetingId,
            'host_url' => $hostUrl,
            'password' => $password,
        ];
    }

    /**
     * @param array<string, mixed> $input
     *
     * @throws ZoomServiceException
     */
    public function generateZoomJoinUrl(array $input): string
    {
        return $this->generateZoomMeetingResult($input)['join_url'];
    }

    /**
     * @param string|null $meetingId
     */
    public function deleteMeetingBestEffort(?string $meetingId): void
    {
        $id = $meetingId !== null ? trim($meetingId) : '';
        if ($id === '') {
            return;
        }

        $this->zoomMeetingService->deleteMeetingBestEffort($id);
    }

    /**
     * @param mixed $value
     */
    private function trimmedNullableString(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * @return string Value at most 50 characters for {@see \App\Models\AffirmationSlot::$zoom_password}.
     */
    private function truncateZoomPassword(string $password): string
    {
        if (strlen($password) <= 50) {
            return $password;
        }

        return substr($password, 0, 50);
    }

    /**
     * @param array<string, mixed> $input
     */
    private function resolveZoomTimezone(array $input): string
    {
        $fallback = (string) config('app.defaults.utc_timezone', 'UTC');
        $tz = $this->trimmedNullableString($input['timezone'] ?? null);

        return $tz ?? $fallback;
    }

    /**
     * @param array<string, mixed> $input
     */
    private function resolveZoomStartLocal(array $input, string $timezone): Carbon
    {
        $startRaw = $input['start_time'] ?? null;
        $dateRaw = $this->trimmedNullableString($input['date'] ?? null);
        if ($startRaw !== null && $startRaw !== '') {
            $s = trim((string) $startRaw);
            if ($dateRaw !== null && $s !== '' && ! str_contains($s, 'T')) {
                return Carbon::parse($dateRaw . ' ' . $s, $timezone);
            }

            return Carbon::parse((string) $startRaw, $timezone);
        }

        return Carbon::now($timezone)->addMinutes(self::DEFAULT_ZOOM_START_OFFSET_MINUTES);
    }

    /**
     * @param array<string, mixed> $input
     */
    private function resolveZoomDurationMinutes(array $input, Carbon $startLocal): int
    {
        $minutes = self::DEFAULT_ZOOM_DURATION_MINUTES;
        $endRaw = $input['end_time'] ?? null;
        $dateRaw = $this->trimmedNullableString($input['date'] ?? null);
        if ($endRaw !== null && $endRaw !== '') {
            $tzName = $startLocal->getTimezone()->getName();
            $e = trim((string) $endRaw);
            if ($dateRaw !== null && $e !== '' && ! str_contains($e, 'T')) {
                $endLocal = Carbon::parse($dateRaw . ' ' . $e, $tzName);
            } else {
                $endLocal = Carbon::parse((string) $endRaw, $tzName);
            }
            if ($endLocal->greaterThan($startLocal)) {
                $minutes = max(1, (int) $startLocal->diffInMinutes($endLocal));
            }
        } elseif (isset($input['duration_minutes']) && $input['duration_minutes'] !== '') {
            $minutes = max(1, (int) $input['duration_minutes']);
        }

        return $minutes;
    }

    /**
     * @param array<string, mixed> $input
     */
    private function resolveZoomTopic(array $input): string
    {
        $explicit = $this->trimmedNullableString($input['topic'] ?? null);
        if ($explicit !== null) {
            return $explicit;
        }

        $affirmationId = $input['affirmation_id'] ?? null;
        if ($affirmationId !== null && $affirmationId !== '') {
            /** @var Affirmation|null $row */
            $row = $this->affirmationRepository->query(['title'])
                ->where('id', (int) $affirmationId)
                ->first();
            if ($row !== null) {
                $title = $this->trimmedNullableString($row->title);
                if ($title !== null) {
                    return $title;
                }
            }
        }

        return (string) trans('affirmationSlot.zoom_default_topic');
    }
}

