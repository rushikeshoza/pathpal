<?php declare(strict_types=1);

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Class KycStoreRequest
 *
 * Form request for validating KYC information storage.
 *
 * @package App\Http\Requests\User
 */
class KycStoreRequest extends FormRequest
{
    private const MAX_LENGTH_20 = 20;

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
                'mobile_number' => preg_replace('/\D/', '', (string)$this->mobile_number),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'country_id'          => ['required', 'exists:countries,id'],
            'address'             => ['required', 'string', 'max:255'],
            'city_id'             => [
                'required',                Rule::exists('cities', 'id')->where('state_id', $this->input('state_id'))
            ],
            'state_id'            => [
                'required',                Rule::exists('states', 'id')->where('country_id', $this->input('country_id'))
            ],
            'postal_code'         => ['required', 'string', 'max:' . self::MAX_LENGTH_20],
            'mobile_country_code' => ['required', 'string', 'max:10'],
            'mobile_number'       => [
                'required',
                'string',
                'regex:/^[0-9+\(\) \-]+$/',
                'not_regex:/^0+$/',
                'min:10',
                'max:' . self::MAX_LENGTH_20,
            ],
            'date_of_birth'       => ['required', 'date_format:d/m/Y', 'before_or_equal:today'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        $mobileNumber = 'mobile number';
        $dob = 'date of birth';

        return [
            'country_id.required'    => trans('validation.required', ['attribute' => 'country']),
            'address.required'       => trans('validation.required', ['attribute' => 'address']),
            'city_id.required'       => trans('validation.required', ['attribute' => 'city']),
            'state_id.required'      => trans('validation.required', ['attribute' => 'state/province']),
            'postal_code.required'   => trans('validation.required', ['attribute' => 'ZIP / postal code']),
            'mobile_country_code.required' => trans('validation.kyc.mobile_country_code.required'),
            'mobile_number.required' => trans('validation.kyc.mobile_number.required'),
            'mobile_number.regex'    => trans('validation.numeric', ['attribute' => $mobileNumber]),
            'mobile_number.not_regex' => trans('validation.numeric', ['attribute' => $mobileNumber]),
            'date_of_birth.required' => trans('validation.required', ['attribute' => $dob]),
            'date_of_birth.date_format' => trans('validation.date_format', [
                'attribute' => $dob,
                'format' => 'DD/MM/YYYY',
            ]),
        ];
    }
}
