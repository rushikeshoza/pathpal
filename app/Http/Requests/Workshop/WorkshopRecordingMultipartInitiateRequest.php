<?php declare(strict_types=1);

namespace App\Http\Requests\Workshop;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates JSON payload for initiating a workshop recording multipart upload (admin).
 */
class WorkshopRecordingMultipartInitiateRequest extends FormRequest
{
    private const MIN_UPLOAD_VALUE = 1;

    /**
     * Only authenticated admin users may initiate multipart recording uploads.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Validation rules for multipart initiate (file metadata only).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $recordingMaxKb = (int) config('workshop.uploads.recording_max_kb', 512000);
        $recordingMaxBytes = $recordingMaxKb * 1024;

        return [
            'file_name' => ['required', 'string', 'max:255'],
            'content_type' => ['nullable', 'string', 'max:100'],
            'file_size' => [
                'required',
                'integer',
                'min:' . self::MIN_UPLOAD_VALUE,
                'max:' . $recordingMaxBytes,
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
}
