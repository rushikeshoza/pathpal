<?php declare(strict_types=1);

namespace App\Http\Requests\Workshop;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates direct (single-file) workshop recording upload from the admin panel.
 */
class WorkshopRecordingUploadRequest extends FormRequest
{
    private const MAX_SAFE_RECORDING_KB = 512000;

    /**
     * Only authenticated admin users may upload workshop recordings.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Validation rules for the recording file.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $recordingMimes = implode(',', config('workshop.uploads.recording_mimes', []));
        $recordingMaxKb = $this->safeUploadLimitKb(
            (int) config('workshop.uploads.recording_max_kb'),
            self::MAX_SAFE_RECORDING_KB
        );

        return [
            'recording_file' => [
                'required',
                'file',
                'mimes:' . $recordingMimes,
                'max:' . $recordingMaxKb,
            ],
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

    private function safeUploadLimitKb(int $configuredLimitKb, int $safeUpperBoundKb): int
    {
        if ($configuredLimitKb < 1) {
            return $safeUpperBoundKb;
        }

        return min($configuredLimitKb, $safeUpperBoundKb);
    }
}

