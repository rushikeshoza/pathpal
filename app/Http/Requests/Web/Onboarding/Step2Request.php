<?php declare(strict_types=1);

namespace App\Http\Requests\Web\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class Step2Request
 *
 * Request validation for the second onboarding step (Type of Grief).
 *
 * @package App\Http\Requests\Web\Onboarding
 */
class Step2Request extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'grief'      => ['required', 'array', 'min:1'],
            'grief.*'    => ['string', 'max:100'],
            'show_grief' => ['nullable', 'boolean'],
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
            'grief.required' => 'Please select the type of grief you have or are experiencing to continue.',
            'grief.min' => 'Please select the type of grief you have or are experiencing to continue.',
        ];
    }
}
