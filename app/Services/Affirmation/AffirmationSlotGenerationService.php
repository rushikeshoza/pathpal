<?php declare(strict_types=1);

// app/Services/Affirmation/AffirmationSlotGenerationService.php

namespace App\Services\Affirmation;

use App\Exceptions\AffirmationSlotGenerationException;
use App\Models\Affirmation;
use App\Repositories\AffirmationRepository;
use Illuminate\Support\Carbon;

/**
 * Builds slot schedules from a date range and daily window (wall-clock in affirmation timezone).
 * Preview returns H:i strings only (no ISO / UTC conversion in the API payload).
 */
class AffirmationSlotGenerationService
{
    private const SLOT_TYPE_DEFAULT = 'PRE_RECORDED';

    /**
     * @param AffirmationRepository $affirmationRepository
     */
    public function __construct(
        protected AffirmationRepository $affirmationRepository,
    ) {
    }

    /**
     * @param array<string, mixed> $input
     *
     * @return array{slots: list<array<string, mixed>>, total: int}
     */
    public function preview(array $input): array
    {
        $affirmationId = (int) $input['affirmation_id'];
        $startDate = (string) $input['start_date'];
        $endDate = (string) $input['end_date'];
        $dailyStart = (string) $input['daily_start_time'];
        $dailyEnd = (string) $input['daily_end_time'];
        $durationMinutes = (int) $input['duration_minutes'];

        /** @var Affirmation|null $affirmation */
        $affirmation = $this->affirmationRepository->query(['id', 'timezone', 'title'])
            ->whereKey($affirmationId)
            ->first();
        if ($affirmation === null) {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.generation_affirmation_missing'));
        }

        $timezone = $this->resolveTimezone($affirmation);
        $rows = $this->buildSlotRows(
            $affirmationId,
            $timezone,
            $startDate,
            $endDate,
            $dailyStart,
            $dailyEnd,
            $durationMinutes
        );

        return $this->formatPreviewPayload($rows);
    }

    /**
     * @param list<array<string, mixed>> $rows
     *
     * @return array{slots: list<array<string, mixed>>, total: int}
     */
    private function formatPreviewPayload(array $rows): array
    {
        $slots = [];
        foreach ($rows as $i => $row) {
            $slots[] = [
                'index' => $i + 1,
                'date' => $row['date'],
                'start_time' => $row['start_time'],
                'end_time' => $row['end_time'],
                'duration_minutes' => $row['duration_minutes'],
                'affirmation_id' => $row['affirmation_id'],
                'timezone' => $row['timezone'],
                'slot_type' => self::SLOT_TYPE_DEFAULT,
            ];
        }

        return [
            'slots' => $slots,
            'total' => count($slots),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildSlotRows(
        int $affirmationId,
        string $timezone,
        string $startDateYmd,
        string $endDateYmd,
        string $dailyStartHhmm,
        string $dailyEndHhmm,
        int $durationMinutes
    ): array {
        if ($durationMinutes < 1) {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.generation_duration_invalid'));
        }

        $rangeStart = Carbon::parse($startDateYmd, $timezone)->startOfDay();
        $rangeEnd = Carbon::parse($endDateYmd, $timezone)->startOfDay();
        if ($rangeEnd->lessThan($rangeStart)) {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.generation_date_range_invalid'));
        }

        $rows = [];
        $day = $rangeStart->copy();
        while ($day->lessThanOrEqualTo($rangeEnd)) {
            foreach (
                $this->slotsForOneDay($affirmationId, $timezone, $day, $dailyStartHhmm, $dailyEndHhmm, $durationMinutes)
                as $row
            ) {
                $rows[] = $row;
            }
            $day->addDay();
        }

        return $this->dedupeSlotRows($rows);
    }

    /**
     * @param list<array<string, mixed>> $rows
     *
     * @return list<array<string, mixed>>
     */
    private function dedupeSlotRows(array $rows): array
    {
        $seen = [];
        $out = [];
        foreach ($rows as $row) {
            $key = ($row['date'] ?? '') . '|' . ($row['start_time'] ?? '') . '|' . ($row['end_time'] ?? '');
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $out[] = $row;
        }

        return $out;
    }

    /**
     * Wall-clock minute precision: align to minute, then force second and micro to zero.
     */
    private function normalizeWallClockMinute(Carbon $instant): Carbon
    {
        $c = $instant->copy()->startOfMinute();
        $c->setSecond(0);
        if (method_exists($c, 'setMicroseconds')) {
            $c->setMicroseconds(0);
        }

        return $c;
    }

    /**
     * Partition [windowStart, windowEnd) into equal slots. Cursor advances only when slotEnd &lt;= windowEnd.
     *
     * @return list<array<string, mixed>>
     */
    private function slotsForOneDay(
        int $affirmationId,
        string $tz,
        Carbon $day,
        string $dailyStartHhmm,
        string $dailyEndHhmm,
        int $durationMinutes
    ): array {
        $dateStr = $day->format('Y-m-d');
        $windowStart = $this->normalizeWallClockMinute(
            Carbon::parse($dateStr . ' ' . trim($dailyStartHhmm), $tz)
        );
        $windowEnd = $this->normalizeWallClockMinute(
            Carbon::parse($dateStr . ' ' . trim($dailyEndHhmm), $tz)
        );
        if ($windowEnd->lessThanOrEqualTo($windowStart)) {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.generation_window_invalid'));
        }

        $totalSeconds = (int) $windowEnd->getTimestamp() - (int) $windowStart->getTimestamp();
        if ($totalSeconds < 1) {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.generation_window_invalid'));
        }

        $slotDurationSeconds = $durationMinutes * 60;
        if ($totalSeconds % $slotDurationSeconds !== 0) {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.generation_duration_remainder'));
        }

        $slots = [];
        $cursor = $this->normalizeWallClockMinute($windowStart->copy());
        while ($cursor->lt($windowEnd)) {
            $slotEnd = $this->normalizeWallClockMinute(
                $cursor->copy()->addMinutes($durationMinutes)
            );
            if ($slotEnd->gt($windowEnd)) {
                break;
            }
            $slots[] = [
                'affirmation_id' => $affirmationId,
                'date' => $dateStr,
                'start_time' => $cursor->format('H:i'),
                'end_time' => $slotEnd->format('H:i'),
                'duration_minutes' => $durationMinutes,
                'timezone' => $tz,
            ];
            $cursor = $this->normalizeWallClockMinute($slotEnd->copy());
        }

        $expectedCount = intdiv($totalSeconds, $slotDurationSeconds);
        if (count($slots) !== $expectedCount) {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.generation_slot_boundary_mismatch'));
        }

        return $slots;
    }

    private function resolveTimezone(Affirmation $affirmation): string
    {
        $tz = trim((string) ($affirmation->timezone ?? ''));
        if ($tz !== '') {
            return $tz;
        }

        return (string) config('app.defaults.utc_timezone', 'UTC');
    }
}
