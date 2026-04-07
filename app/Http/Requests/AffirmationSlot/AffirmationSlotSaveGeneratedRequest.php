<?php declare(strict_types=1);

// app/Http/Requests/AffirmationSlot/AffirmationSlotSaveGeneratedRequest.php

namespace App\Http\Requests\AffirmationSlot;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use Illuminate\Validation\Validator;

/**
 * Multipart persist: JSON slot metadata + per-index mp4 files for PRE_RECORDED rows.
 */
class AffirmationSlotSaveGeneratedRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $raw = $this->input('slots');
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $this->merge(['slots' => $decoded]);
            }
        }
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'affirmation_id' => 'required|integer|exists:affirmations,id',
            'slots' => 'required|array|min:1',
            'slots.*.affirmation_id' => 'required|integer|exists:affirmations,id',
            'slots.*.date' => 'required|date_format:Y-m-d',
            'slots.*.start_time' => 'required|date_format:H:i',
            'slots.*.end_time' => 'required|date_format:H:i',
            'slots.*.duration_minutes' => AffirmationSlotRules::DURATION_MINUTES,
            'slots.*.slot_type' => 'required|string|in:PRE_RECORDED,LIVE',
            'slots.*.timezone' => 'nullable|string|max:100',
        ];
    }

    /**
     * @return void
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $rootId = (int) ($this->input('affirmation_id') ?? 0);
            $slots = $this->input('slots', []);
            if (! is_array($slots)) {
                return;
            }
            foreach ($slots as $i => $slot) {
                if (! is_array($slot)) {
                    continue;
                }
                $this->validateSlotRow($v, $rootId, $i, $slot);
            }
        });
    }

    /**
     * @param Validator     $v
     * @param int           $rootId
     * @param int|string    $i
     * @param array<mixed>  $slot
     *
     * @return void
     */
    private function validateSlotRow(Validator $v, int $rootId, int|string $i, array $slot): void
    {
        $this->validateAffirmationIdMatchesRoot($v, $rootId, $i, $slot);
        $this->validateEndAfterStartWhenPossible($v, $i, $slot);
        $this->validatePreRecordedVideoWhenNeeded($v, $i, $slot);
    }

    /**
     * @param Validator     $v
     * @param int           $rootId
     * @param int|string    $i
     * @param array<mixed>  $slot
     *
     * @return void
     */
    private function validateAffirmationIdMatchesRoot(Validator $v, int $rootId, int|string $i, array $slot): void
    {
        $rowId = (int) ($slot['affirmation_id'] ?? 0);
        if ($rowId === $rootId) {
            return;
        }

        $v->errors()->add(
            'slots.' . $i . '.affirmation_id',
            trans('affirmationSlot.save_affirmation_mismatch')
        );
    }

    /**
     * @param Validator     $v
     * @param int|string    $i
     * @param array<mixed>  $slot
     *
     * @return void
     */
    private function validateEndAfterStartWhenPossible(Validator $v, int|string $i, array $slot): void
    {
        $dateStr = trim((string) ($slot['date'] ?? ''));
        $start = $slot['start_time'] ?? null;
        $end = $slot['end_time'] ?? null;

        if (! $this->canCompareStartEnd($dateStr, $start, $end)) {
            return;
        }

        $tzName = $this->normalizeTimezoneName($slot['timezone'] ?? 'UTC');

        try {
            $s = Carbon::parse($dateStr . ' ' . (string) $start, $tzName);
            $e = Carbon::parse($dateStr . ' ' . (string) $end, $tzName);
            if ($e->lessThanOrEqualTo($s)) {
                $v->errors()->add(
                    'slots.' . $i . '.end_time',
                    trans('affirmationSlot.save_end_after_start')
                );
            }
        } catch (\Throwable) {
            // Handled by date rules.
        }
    }

    /**
     * @param string     $dateStr
     * @param mixed|null $start
     * @param mixed|null $end
     *
     * @return bool
     */
    private function canCompareStartEnd(string $dateStr, mixed $start, mixed $end): bool
    {
        if ($dateStr === '') {
            return false;
        }

        if ($start === null || $end === null) {
            return false;
        }

        return $start !== '' && $end !== '';
    }

    /**
     * @param mixed $timezone
     *
     * @return string
     */
    private function normalizeTimezoneName(mixed $timezone): string
    {
        $tzName = trim((string) $timezone);

        return $tzName !== '' ? $tzName : 'UTC';
    }

    /**
     * @param Validator     $v
     * @param int|string    $i
     * @param array<mixed>  $slot
     *
     * @return void
     */
    private function validatePreRecordedVideoWhenNeeded(Validator $v, int|string $i, array $slot): void
    {
        $type = (string) ($slot['slot_type'] ?? '');
        if ($type !== 'PRE_RECORDED') {
            return;
        }

        $this->assertValidPreRecordedVideo($v, $i);
    }

    /**
     * @return void
     */
    private function assertValidPreRecordedVideo(Validator $v, int|string $i): void
    {
        $file = $this->file('video_slot.' . $i);
        if (! $file instanceof UploadedFile || ! $file->isValid()) {
            $v->errors()->add(
                'video_slot.' . $i,
                trans('affirmationSlot.save_video_required')
            );

            return;
        }
        $inner = ValidatorFacade::make(
            ['f' => $file],
            ['f' => ['required', 'file', 'mimes:mp4', 'max:51200']]
        );
        if ($inner->fails()) {
            foreach ($inner->errors()->all() as $msg) {
                $v->errors()->add('video_slot.' . $i, $msg);
            }
        }
    }
}
