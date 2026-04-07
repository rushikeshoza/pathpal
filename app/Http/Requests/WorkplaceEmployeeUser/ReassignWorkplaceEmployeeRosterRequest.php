<?php declare(strict_types=1);

namespace App\Http\Requests\WorkplaceEmployeeUser;

use App\Models\AdminUser;
use App\Support\Workplace\WorkplaceEmployeeUserCreationValidation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReassignWorkplaceEmployeeRosterRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        $user = auth('admin')->user();

        if (!$user instanceof AdminUser) {
            return false;
        }

        return $user->can('workplaces-reassign-employees');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'roster_uuid' => [
                'required',
                'uuid',
                Rule::exists('workplace_employees', 'uuid')->whereNull('deleted_at'),
            ],
            'workplace_id' => WorkplaceEmployeeUserCreationValidation::activeWorkplaceIdRules(),
        ];
    }
}
