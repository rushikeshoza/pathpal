<?php declare(strict_types=1);

namespace App\Http\Requests\Resource;

use App\Support\Resource\ResourceRequestValidationConstants;
use Illuminate\Foundation\Http\FormRequest;

class ResourceUpdateRequest extends FormRequest
{
    /**
     * Prepare the data for validation.
     *
     * We derive `resource_type` from the selected section and set media presence flags
     * so the client-side validator can match server behavior on edit.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        // Intentionally no database access here.
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:resource_categories,id'],
            'section_id' => ['required', 'integer', 'exists:resource_sections,id'],
            'title' => ['required', 'string', 'min:1', 'max:255'],
            'display_image' => ['nullable', 'image', 'max:5120'],
            'display_image_uploaded_path' => [
                'nullable',
                'string',
                ResourceRequestValidationConstants::UPLOADED_PATH_MAX,
            ],
            'audio_2_min' => [
                'nullable',
                'file',
                ResourceRequestValidationConstants::AUDIO_FILE_MIMES,
                ResourceRequestValidationConstants::AUDIO_FILE_MAX_KILOBYTES,
            ],
            'audio_5_min' => [
                'nullable',
                'file',
                ResourceRequestValidationConstants::AUDIO_FILE_MIMES,
                ResourceRequestValidationConstants::AUDIO_FILE_MAX_KILOBYTES,
            ],
            'audio_10_min' => [
                'nullable',
                'file',
                ResourceRequestValidationConstants::AUDIO_FILE_MIMES,
                ResourceRequestValidationConstants::AUDIO_FILE_MAX_KILOBYTES,
            ],
            'audio_2_min_uploaded_path' => [
                'nullable',
                'string',
                ResourceRequestValidationConstants::UPLOADED_PATH_MAX,
            ],
            'audio_5_min_uploaded_path' => [
                'nullable',
                'string',
                ResourceRequestValidationConstants::UPLOADED_PATH_MAX,
            ],
            'audio_10_min_uploaded_path' => [
                'nullable',
                'string',
                ResourceRequestValidationConstants::UPLOADED_PATH_MAX,
            ],
            'resource_video_id' => [
                'nullable',
                'integer',
                'exists:resource_videos,id',
            ],
            'pdf_file' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
            'pdf_file_uploaded_path' => [
                'nullable',
                'string',
                ResourceRequestValidationConstants::UPLOADED_PATH_MAX,
            ],
            'content_created_date' => [
                'nullable',
                'date',
            ],
            'content_text' => [
                'nullable',
                'string',
            ],
            'workshop_id' => [
                'nullable',
                'integer',
                'exists:workshops,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => trans('resources.validation.category_required'),
            'section_id.required' => trans('resources.validation.section_required'),
            'title.required' => trans('resources.validation.title_required'),
            'display_image.image' => trans('resources.validation.display_image_invalid'),
            'display_image.uploaded' => trans('resources.validation.image_upload_failed'),
            'resource_video_id.required' => trans('resources.validation.video_option_required'),
            'pdf_file.mimes' => trans('resources.validation.pdf_invalid'),
            'pdf_file.max' => trans('resources.validation.pdf_max'),
            'pdf_file.uploaded' => trans('resources.validation.pdf_upload_failed'),
            'pdf_file.required_without' => trans('resources.validation.pdf_required'),
            'audio_2_min.mimes' => trans('resources.validation.audio_invalid'),
            'audio_5_min.mimes' => trans('resources.validation.audio_invalid'),
            'audio_10_min.mimes' => trans('resources.validation.audio_invalid'),
            'display_image.max' => trans('resources.validation.image_max'),
            'audio_2_min.max' => trans('resources.validation.audio_max'),
            'audio_5_min.max' => trans('resources.validation.audio_max'),
            'audio_10_min.max' => trans('resources.validation.audio_max'),
            'audio_2_min.uploaded' => trans('resources.validation.audio_upload_failed'),
            'audio_5_min.uploaded' => trans('resources.validation.audio_upload_failed'),
            'audio_10_min.uploaded' => trans('resources.validation.audio_upload_failed'),
            'audio_2_min.required_without' => trans('resources.validation.audio_2_required'),
            'audio_5_min.required_without' => trans('resources.validation.audio_5_required'),
            'audio_10_min.required_without' => trans('resources.validation.audio_10_required'),
            'content_created_date.required' => trans('resources.validation.content_date_required'),
            'content_text.required' => trans('resources.validation.content_text_required'),
            'workshop_id.required' => trans('resources.validation.workshop_required'),
        ];
    }
}
