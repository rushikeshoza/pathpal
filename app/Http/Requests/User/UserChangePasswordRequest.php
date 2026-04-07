<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Class UserChangePasswordRequest
 *
 * Form request class for updating password of an user.
 *
 * @package App\Http\Requests
 */
class UserChangePasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool True if the user is authorized, false otherwise.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string> The validation rules.
     */
    public function rules(): array
    {
        return [
            'new_password' => [
                'required',
                'string',
                Password::min(8)->mixedCase()->numbers()->symbols()->max(15),
            ],
            'confirm_password' => 'required|same:new_password',
        ];
    }
}
