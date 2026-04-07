<?php

namespace App\Http\Requests\ResourceCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResourceCategoryUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $resourceCategoryId = $this->route('resourceCategoryUuid');

        return [
            'name' => [
                'required',
                'string',
                'min:1',
                'max:255',
                Rule::unique('resource_categories', 'name')->ignore($resourceCategoryId, 'uuid'),
            ],
        ];
    }
    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => trans('resourceCategory.validation.name_required'),
            'name.unique' => trans('resourceCategory.validation.name_unique'),
        ];
    }
}

