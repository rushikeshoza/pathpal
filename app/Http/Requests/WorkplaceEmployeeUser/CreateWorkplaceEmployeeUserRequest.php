<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkplaceEmployeeUser;

use App\Support\Workplace\WorkplaceEmployeeUserCreationValidation;
use Illuminate\Foundation\Http\FormRequest;

class CreateWorkplaceEmployeeUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => WorkplaceEmployeeUserCreationValidation::emailRulesForCreateForm(),
            'workplace_id' => WorkplaceEmployeeUserCreationValidation::workplaceIdRules(),
        ];
    }
}
