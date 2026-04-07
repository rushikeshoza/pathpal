<?php

declare(strict_types=1);

// app/Http/Requests/Profile/UpdatePhoneRequest.php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Class UpdatePhoneRequest
 *
 * Validation for updating phone number.
 *
 * @package App\Http\Requests\Profile
 */
final class UpdatePhoneRequest extends FormRequest
{
    /**
     * @var string
     */
    private const REQUIRED_RULE = 'required';

    /**
     * @var string
     */
    private const STRING_RULE = 'string';

    /**
     * @var string
     */
    private const VALID_PHONE_TRANS = 'profile.valid_phone';

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->mobile_number) {
            $this->merge([
                'mobile_number' => preg_replace('/\D/', '', (string) $this->mobile_number),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'mobile_number' => [
                self::REQUIRED_RULE,
                self::STRING_RULE,
                'regex:/^[0-9]+$/',
                'not_regex:/^0+$/',
                'min:10',
                'max:20',
            ],
            'mobile_country_code' => [
                self::REQUIRED_RULE,
                self::STRING_RULE,
                'max:10',
            ],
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
            'mobile_number.required' => trans(self::VALID_PHONE_TRANS),
            'mobile_number.min' => trans('profile.phone_min_digits'),
            'mobile_number.regex' => trans(self::VALID_PHONE_TRANS),
            'mobile_number.not_regex' => trans(self::VALID_PHONE_TRANS),
        ];
    }
}
