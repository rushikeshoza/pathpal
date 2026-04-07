<?php declare(strict_types=1);

namespace App\Http\Requests\Coach;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CoachUpdateRequest extends FormRequest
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
        $coachUuid = $this->route('coachUuid');

        return [
            'coach_name' => [
                'required',
                'string',
                'min:1',
                'max:200',
                Rule::unique('coaches', 'coach_name')->ignore($coachUuid, 'uuid'),
            ],
            'bio' => 'required|string|max:500',
            'profile_image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'specialities' => 'required|array|min:1|max:5',
            'specialities.*' => 'int|exists:specialities,id|distinct',
        ];
    }
}

