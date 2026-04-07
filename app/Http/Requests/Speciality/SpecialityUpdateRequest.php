<?php

namespace App\Http\Requests\Speciality;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SpecialityUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $specialityId = $this->route('specialityUuid');

        return [
            'name' => [
                'required',
                'string',
                'min:1',
                'max:255',
                Rule::unique('specialities', 'name')->ignore($specialityId, 'uuid'),
            ],
        ];
    }
}

