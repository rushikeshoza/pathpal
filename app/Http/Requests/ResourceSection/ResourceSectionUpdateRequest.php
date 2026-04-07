<?php declare(strict_types=1);

namespace App\Http\Requests\ResourceSection;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ResourceSectionUpdateRequest extends FormRequest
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
        $resourceSectionUuid = $this->route('resourceSectionUuid');

        return [
            'category_id' => ['required', 'integer', 'exists:resource_categories,id'],
            'name' => [
                'required',
                'string',
                'min:1',
                'max:255',
                Rule::unique('resource_sections', 'name')
                    ->where(fn ($query) => $query->where('category_id', $this->input('category_id')))
                    ->ignore($resourceSectionUuid, 'uuid'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => trans('resourceSection.validation.category_required'),
            'name.required' => trans('resourceSection.validation.name_required'),
            'name.unique' => trans('resourceSection.validation.name_unique'),
        ];
    }
}
