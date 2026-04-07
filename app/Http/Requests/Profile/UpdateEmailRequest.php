<?php

declare(strict_types=1);

// app/Http/Requests/Profile/UpdateEmailRequest.php

namespace App\Http\Requests\Profile;

use App\Enums\UserTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Class UpdateEmailRequest
 *
 * Validation for updating email address.
 *
 * @package App\Http\Requests\Profile
 */
final class UpdateEmailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->account_type === UserTypeEnum::INDIVIDUAL->value;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')
                    ->ignore(Auth::id())
                    ->whereNull('deleted_at'),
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
            'email.required' => trans('profile.valid_email'),
            'email.email' => trans('profile.valid_email'),
            'email.unique' => trans('profile.email_taken'),
        ];
    }
}
