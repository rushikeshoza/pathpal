<?php

namespace App\Http\Requests\AdminUser;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\AdminUser;
use App\Models\Role;

/**
 * Class AdminUserUpdateRequest
 *
 * Form request class for updating an admin user.
 *
 * @package App\Http\Requests
 */
class AdminUserUpdateRequest extends FormRequest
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
                ->ignore($this->adminUserUuid, 'uuid')->whereNull('deleted_at'),
                'role_id' => 'sometimes|numeric|'.Rule::exists(Role::class, 'id')->whereNull('deleted_at').'|nullable',
        ];
    }
}
