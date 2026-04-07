<?php declare(strict_types=1);

namespace App\Http\Requests\Web\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class Step3PhotoUploadRequest
 *
 * Form request for Step 3 Photos validation.
 *
 * @package App\Http\Requests\Web\Onboarding
 */
class Step3PhotoUploadRequest extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'], // 5MB
            'position' => ['required', 'integer', 'min:1', 'max:6'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.max' => 'Only photos less than 5 MB can be uploaded.',
            'file.mimes' => 'Supported formats are .jpg, .png & .jpeg.',
            'file.image' => 'Supported formats are .jpg, .png & .jpeg.',
        ];
    }
}
