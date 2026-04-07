<?php declare(strict_types=1);

namespace App\Http\Requests\Workshop;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates JSON payload for completing a workshop recording multipart upload (admin).
 */
class WorkshopRecordingMultipartCompleteRequest extends FormRequest
{
    private const MIN_PARTS_VALUE = 1;

    /**
     * Only authenticated admin users may complete multipart recording uploads.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Validation rules for multipart complete (S3 upload id, key, and part ETags).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'upload_id' => ['required', 'string'],
            'key' => ['required', 'string'],
            'parts' => ['required', 'array', 'min:' . self::MIN_PARTS_VALUE],
            'parts.*.part_number' => ['required', 'integer', 'min:' . self::MIN_PARTS_VALUE],
            'parts.*.etag' => ['required', 'string'],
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
