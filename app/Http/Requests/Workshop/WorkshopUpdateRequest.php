<?php declare(strict_types=1);

namespace App\Http\Requests\Workshop;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Validates admin workshop edit/update payload (including optional media replacements).
 */
class WorkshopUpdateRequest extends FormRequest
{
    private const MAX_SAFE_IMAGE_KB = 10240;
    private const MAX_SAFE_VIDEO_KB = 512000;
    private const DATE_FORMAT = 'Y-m-d';
    private const DATE_TIME_FORMAT = 'Y-m-d H:i';

    /**
     * Only authenticated admin users may update workshops.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Normalize string fields before rule evaluation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('title')) {
            $this->merge(['title' => trim((string) $this->input('title'))]);
        }
    }

    /**
     * Validation rules for workshop fields.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $maxCapacity = (int) config('workshop.max_capacity', 1000);
        $imageMimes = implode(',', config('workshop.uploads.image_mimes', []));
        $videoMimes = implode(',', config('workshop.uploads.video_mimes', []));
        $imageMaxKb = $this->safeUploadLimitKb(
            (int) config('workshop.uploads.image_max_kb'),
            self::MAX_SAFE_IMAGE_KB
        );
        $videoMaxKb = $this->safeUploadLimitKb(
            (int) config('workshop.uploads.video_max_kb'),
            self::MAX_SAFE_VIDEO_KB
        );

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'category_id' => ['required', 'integer', 'exists:workshop_categories,id'],
            'workshop_fee' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'workshop_image' => [
                'nullable',
                'file',
                'mimes:' . $imageMimes,
                'max:' . $imageMaxKb,
            ],
            'pre_recorded_video' => [
                'nullable',
                'file',
                'mimes:' . $videoMimes,
                'max:' . $videoMaxKb,
            ],
            'coach_id' => ['required', 'integer', 'exists:coaches,id'],
            'workshop_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'timezone_id' => ['required', 'integer', 'exists:timezones,id'],
            'max_capacity' => ['required', 'integer', 'min:1', 'max:' . $maxCapacity],
        ];
    }

    /**
     * Custom validation messages; falls back to empty array if translation is not an array.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $messages = trans('validation.workshop');

        return is_array($messages) ? $messages : [];
    }

    /**
     * Additional validation: prevent selecting a past start time for today's date.
     *
     * @param Validator $validator
     * @return void
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $date = (string) $this->input('workshop_date', '');
            $startTime = (string) $this->input('start_time', '');
            $endTime = (string) $this->input('end_time', '');
            $durationMinutes = (int) $this->input('duration_minutes', 0);
            $timezoneId = (int) $this->input('timezone_id', 0);
            $timezone = $this->resolveTimezoneNameById($timezoneId);

            if (trim($date) === '') {
                return;
            }

            if (! $this->validateWorkshopDateNotPast($validator, $date, $timezone)) {
                return;
            }

            if (trim($startTime) === '') {
                return;
            }

            $this->validateStartTimeNotPastForToday($validator, $date, $startTime, $timezone);
            $this->validateDurationMatches($validator, $date, $startTime, $endTime, $durationMinutes, $timezone);
        });
    }

    /**
     * @param int $timezoneId
     * @return string
     */
    private function resolveTimezoneNameById(int $timezoneId): string
    {
        $name = DB::table('timezones')->where('id', $timezoneId)->value('name');
        $name = is_string($name) ? trim($name) : '';

        return $name !== '' ? $name : (string) config('app.timezone');
    }

    /**
     * Prevent selecting a past workshop date (timezone-aware).
     *
     * @param Validator $validator
     * @param string $date
     * @param string $timezone
     * @return bool True when date is acceptable or cannot be parsed.
     */
    private function validateWorkshopDateNotPast(Validator $validator, string $date, string $timezone): bool
    {
        try {
            $dateOnly = Carbon::createFromFormat(self::DATE_FORMAT, $date, $timezone)->startOfDay();
            $today = Carbon::now($timezone)->startOfDay();
        } catch (\Throwable $e) {
            return true;
        }

        if ($dateOnly->lt($today)) {
            $validator->errors()->add('workshop_date', (string) trans('validation.workshop.workshop_date.past'));
            return false;
        }

        return true;
    }

    /**
     * Prevent selecting a past start time for today's date (timezone-aware).
     *
     * @param Validator $validator
     * @param string $date
     * @param string $startTime
     * @param string $timezone
     * @return void
     */
    private function validateStartTimeNotPastForToday(
        Validator $validator,
        string $date,
        string $startTime,
        string $workshopTimezone
    ): void {
        $appTimezone = (string) config('app.timezone');

        try {
            $startAt = Carbon::createFromFormat(
                self::DATE_TIME_FORMAT,
                $date . ' ' . $startTime,
                $workshopTimezone
            );
            $nowWorkshop = Carbon::now($workshopTimezone);
        } catch (\Throwable $e) {
            return;
        }

        if (! $startAt->isSameDay($nowWorkshop)) {
            return;
        }

        $nowApp = Carbon::now($appTimezone);
        $startAtApp = $startAt->copy()->setTimezone($appTimezone);

        if ($startAtApp->lt($nowApp)) {
            $validator->errors()->add(
                'start_time',
                $this->translatedMessage(
                    'validation.workshop.start_time.past_for_today',
                    'Workshop start time cannot be in the past for today.'
                )
            );
        }
    }

    /**
     * Enforce end time equals start time + duration.
     *
     * @param Validator $validator
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int $durationMinutes
     * @param string $timezone
     * @return void
     */
    private function validateDurationMatches(
        Validator $validator,
        string $date,
        string $startTime,
        string $endTime,
        int $durationMinutes,
        string $timezone
    ): void {
        if (trim($endTime) === '' || $durationMinutes < 1) {
            return;
        }

        try {
            $startAt = Carbon::createFromFormat(self::DATE_TIME_FORMAT, $date . ' ' . $startTime, $timezone);
            $endAt = Carbon::createFromFormat(self::DATE_TIME_FORMAT, $date . ' ' . $endTime, $timezone);
        } catch (\Throwable $e) {
            return;
        }

        $minutes = (int) $startAt->diffInMinutes($endAt, false);
        if ($minutes !== $durationMinutes) {
            $validator->errors()->add(
                'end_time',
                $this->translatedMessage(
                    'validation.workshop.end_time.duration_mismatch',
                    'End time must match the selected duration.'
                )
            );
        }
    }

    /**
     * @param string $key
     * @param string $fallback
     * @return string
     */
    private function translatedMessage(string $key, string $fallback): string
    {
        $message = (string) trans($key);

        return $message === $key ? $fallback : $message;
    }

    private function safeUploadLimitKb(int $configuredLimitKb, int $safeUpperBoundKb): int
    {
        if ($configuredLimitKb < 1) {
            return $safeUpperBoundKb;
        }

        return min($configuredLimitKb, $safeUpperBoundKb);
    }
}

