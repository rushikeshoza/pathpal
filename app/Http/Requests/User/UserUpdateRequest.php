<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;

/**
 * Class UserUpdateRequest
 *
 * Form request class for updating an user.
 *
 * @package App\Http\Requests
 */
class UserUpdateRequest extends FormRequest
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
            'first_name' => 'required|string|min:1|max:255',
            'last_name' => 'required|string|min:1|max:255',
            'email' => 'required|email|min:1|max:255|'.Rule::unique(User::class, 'email')
                ->ignore($this->userUuid, 'uuid')->whereNull('deleted_at'),
            'mobile_number' => 'required|digits:10',
            'date_of_birth' => 'required|date_format:Y-m-d|before:today',
            'status' => 'sometimes|in:1,0',
        ];
    }
}
