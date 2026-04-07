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
class KycInfoUpdateRequest extends FormRequest
{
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
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'country_id'          => ['required', 'exists:countries,uuid'],
            'address'             => ['required', 'string', 'max:255'],
            'city_id'             => ['required', 'exists:cities,uuid'],
            'state_id'            => ['required', 'exists:states,uuid'],
            'postal_code'         => ['required', 'string', 'max:20'],
            'mobile_country_code' => ['required', 'string', 'max:10'],
            'mobile_number'       => ['required', 'digits_between:10,20'],
            'date_of_birth'       => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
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
            'country_id.required'    => trans('validation.required', ['attribute' => 'country']),
            'address.required'       => trans('validation.required', ['attribute' => 'address']),
            'city_id.required'       => trans('validation.required', ['attribute' => 'city']),
            'state_id.required'      => trans('validation.required', ['attribute' => 'state/province']),
            'postal_code.required'   => trans('validation.required', ['attribute' => 'ZIP / postal code']),
            'mobile_country_code.required' => trans('validation.required', ['attribute' => 'country code']),
            'mobile_number.required' => trans('validation.required', ['attribute' => 'mobile number']),
            'mobile_number.digits_between' => trans(
                'validation.digits_between',
                ['attribute' => 'mobile number', 'min' => 10, 'max' => 20]
            ),
            'date_of_birth.required' => trans('validation.required', ['attribute' => 'date of birth']),
            'date_of_birth.date_format' => trans('validation.date_format',
                ['attribute' => 'date of birth', 'format' => 'YYYY-MM-DD']),
        ];
    }
}
