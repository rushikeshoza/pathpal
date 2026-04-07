<?php declare(strict_types=1);

namespace App\Http\Requests\Workshop;

use Illuminate\Foundation\Http\FormRequest;

class WorkshopInitiateRecordingUploadRequest extends FormRequest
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
     * Validation rules for starting a multipart recording upload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $maxBytes = (int) config('workshop.uploads.recording_max_kb', 512000) * 1024;

        return [
            'file_name' => ['required', 'string', 'max:255'],
            'content_type' => ['nullable', 'string', 'max:100'],
            'file_size' => ['required', 'integer', 'min:1', 'max:' . $maxBytes],
        ];
    }

    /**
     * Custom messages for workshop recording initiate validation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return trans('validation.workshop');
    }
}
