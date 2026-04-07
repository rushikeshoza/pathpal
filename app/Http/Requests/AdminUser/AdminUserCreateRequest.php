<?php

namespace App\Http\Requests\AdminUser;

use App\Models\AdminUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Role;
use Illuminate\Validation\Rules\Password;

/**
 * Class AdminUserCreateRequest
 *
 * Form request class for creating an admin user.
 *
 * @package App\Http\Requests
 */
class AdminUserCreateRequest extends FormRequest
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
            'name' => 'required|string|min:1|max:255',
            'email' => 'required|email|min:1|max:255|'.Rule::unique(AdminUser::class, 'email')
                ->whereNull('deleted_at'),
            'password' => [
                'required',
                'string',
                Password::min(8)->mixedCase()->numbers()->symbols()->max(15),
            ],
            'role_id' => 'sometimes|numeric|'.Rule::exists(Role::class, 'id')->whereNull('deleted_at').'|nullable',
        ];
    }
}
