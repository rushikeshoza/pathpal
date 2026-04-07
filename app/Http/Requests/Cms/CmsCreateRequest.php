<?php

namespace App\Http\Requests\Cms;

use App\Models\Cms;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CmsCreateRequest extends FormRequest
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
        return [
            "content" => "required|min:5",
            "title" => "required|min:1|string|max:255",
            "meta_title" => "required|string|min:1|max:255",
            "meta_keywords" => "required|max:255|string|min:1",
            "meta_description" => "string|required|min:1|max:255",
            "slug" => "required|string|min:1|max:255|".Rule::unique(Cms::class, "slug")->whereNull("deleted_at"),
            "status" => "required|in:1,0",
        ];
    }
}
