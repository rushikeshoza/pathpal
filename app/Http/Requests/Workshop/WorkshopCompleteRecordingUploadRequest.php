<?php declare(strict_types=1);

namespace App\Http\Requests\Workshop;

use Illuminate\Foundation\Http\FormRequest;

class WorkshopCompleteRecordingUploadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for completing a multipart recording upload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'upload_id' => ['required', 'string'],
            'key' => ['required', 'string'],
            'parts' => ['required', 'array', 'min:1'],
            'parts.*.part_number' => ['required', 'integer', 'min:1'],
            'parts.*.etag' => ['required', 'string'],
        ];
    }

    /**
     * Custom messages for workshop recording complete validation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return trans('validation.workshop');
    }
}
