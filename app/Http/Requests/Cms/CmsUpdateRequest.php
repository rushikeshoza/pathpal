<?php

namespace App\Http\Requests\Cms;

use App\Models\Cms;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CmsUpdateRequest extends FormRequest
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
        $rule = Rule::unique(Cms::class, "slug")->ignore($this->cmsUuid, "uuid")->whereNull("deleted_at");

        return [
            "content" => "required",
            "title" => "required|min:1|string|max:255",
            "meta_title" => "required|string|min:1|max:255",
            "slug" => "required|max:255|string|min:1|" . $rule,
            "meta_keywords" => "string|required|min:1|max:255",
            "meta_description" => "min:1|required|string|max:255",
            "status" => "sometimes|in:1,0",
        ];
    }
}
