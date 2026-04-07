<?php declare(strict_types=1);

namespace App\Http\Requests\ResourceSection;

use App\Enums\ResourceTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResourceSectionCreateRequest extends FormRequest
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
        return [
            'category_id' => ['required', 'integer', 'exists:resource_categories,id'],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:255',
                Rule::unique('resource_sections', 'name')->where(
                    fn ($query) => $query->where('category_id', $this->input('category_id'))
                ),
            ],
            'resource_type' => ['required', Rule::enum(ResourceTypeEnum::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => trans('resourceSection.validation.category_required'),
            'name.required' => trans('resourceSection.validation.name_required'),
            'name.unique' => trans('resourceSection.validation.name_unique'),
            'resource_type.required' => trans('resourceSection.validation.resource_type_required'),
            'resource_type.enum' => trans('resourceSection.validation.resource_type_invalid'),
        ];
    }
}
