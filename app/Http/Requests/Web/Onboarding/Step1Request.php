<?php
namespace App\Http\Requests\Web\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class Step1Request
 *
 * Request validation for the first onboarding step.
 *
 * @package App\Http\Requests\Web\Onboarding
 */
class Step1Request extends FormRequest
{
    private const MAX_LENGTH_SHORT = 'max:50';
    private const MAX_LENGTH_MEDIUM = 'max:100';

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
     * @return array
     */
    public function rules(): array
    {
        return [
            'gender'           => ['required', 'string', self::MAX_LENGTH_SHORT],
            'ethnicity'        => ['nullable', 'string', self::MAX_LENGTH_MEDIUM],
            'hair_color'       => ['nullable', 'string', self::MAX_LENGTH_SHORT],
            'eye_color'        => ['nullable', 'string', self::MAX_LENGTH_SHORT],
            'religion'         => ['nullable', 'string', self::MAX_LENGTH_MEDIUM],
            'education_level'  => ['nullable', 'string', self::MAX_LENGTH_MEDIUM],
            'spoken_languages' => ['nullable', 'array'],
            'spoken_languages.*' => ['string', self::MAX_LENGTH_SHORT],
            'occupation'       => ['nullable', 'string', 'regex:/^[a-zA-Z0-9 ]*$/', 'max:20'],
            'children'         => ['nullable', 'boolean'],
            'pets'             => ['nullable', 'boolean'],
            'show_gender'      => ['nullable', 'boolean'],
            'show_ethnicity'   => ['nullable', 'boolean'],
        ];
    }
}
