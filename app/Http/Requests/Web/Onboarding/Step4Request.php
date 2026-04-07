<?php
namespace App\Http\Requests\Web\Onboarding;

use App\Enums\GenderPreferenceEnum;
use App\Enums\RelationshipTypeEnum;
use App\Enums\SexualityEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class Step4Request
 *
 * Request validation for the fourth onboarding step.
 *
 * @package App\Http\Requests\Web\Onboarding
 */
class Step4Request extends FormRequest
{
    private const MAX_LENGTH = 'max:50';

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
            'sexuality'         => ['required', 'string', self::MAX_LENGTH, Rule::enum(SexualityEnum::class)],
            'gender_preference' => ['required', 'string', self::MAX_LENGTH, Rule::enum(GenderPreferenceEnum::class)],
            'relationship_type' => ['required', 'string', self::MAX_LENGTH, Rule::enum(RelationshipTypeEnum::class)],
            'show_sexuality'    => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'sexuality.required'         => trans('onboarding.get_started.validation.required'),
            'gender_preference.required' => trans('onboarding.get_started.validation.required'),
            'relationship_type.required' => trans('onboarding.get_started.validation.required'),
        ];
    }
}
