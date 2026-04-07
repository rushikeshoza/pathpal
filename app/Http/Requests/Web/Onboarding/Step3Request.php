<?php
namespace App\Http\Requests\Web\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class Step3Request
 *
 * Form request for Step 3 (Bio) validation.
 *
 * @package App\Http\Requests\Web\Onboarding
 */
class Step3Request extends FormRequest
{
    private const MAX_LENGTH = 'max:125';
    private const MAX_LENGTH_MESSAGE = 'Text cannot exceed 125 characters.';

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
            'bio_headline' => ['nullable', 'string', self::MAX_LENGTH],
            'bio' => ['nullable', 'string', self::MAX_LENGTH],
            'morning_motivation' => ['nullable', 'string', self::MAX_LENGTH],
            'future_plans' => ['nullable', 'string', self::MAX_LENGTH],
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
            'bio_headline.max' => self::MAX_LENGTH_MESSAGE,
            'bio.max' => self::MAX_LENGTH_MESSAGE,
            'morning_motivation.max' => self::MAX_LENGTH_MESSAGE,
            'future_plans.max' => self::MAX_LENGTH_MESSAGE,
        ];
    }
}
