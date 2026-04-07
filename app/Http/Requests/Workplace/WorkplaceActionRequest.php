<?php declare(strict_types=1);

namespace App\Http\Requests\Workplace;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkplaceActionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare route parameters for validation.
     *
     * @return array<string, mixed>
     */
    public function validationData(): array
    {
        return [
            'workplaceId' => $this->route('workplaceId'),
        ] + $this->all();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'workplaceId' => [
                'required',
                'integer',
                Rule::exists('workplaces', 'id')->whereNull('deleted_at'),
            ],
        ];
    }
}
