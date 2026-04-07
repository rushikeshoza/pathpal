<?php declare(strict_types=1);

namespace App\Http\Requests\Workshop;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkshopBookingListRequest extends FormRequest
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
     */
    public function validationData(): array
    {
        return [
            'workshopId' => $this->route('workshopId'),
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
            'workshopId' => [
                'required',
                'integer',
                Rule::exists('workshops', 'id')->whereNull('deleted_at'),
            ],
        ];
    }
}
