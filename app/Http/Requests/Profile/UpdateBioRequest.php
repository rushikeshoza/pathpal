<?php

declare(strict_types=1);

// app/Http/Requests/Profile/UpdateBioRequest.php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateBioRequest
 */
class UpdateBioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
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
            'headline'          => ['nullable', 'string', 'max:125'],
            'profile_paragraph' => ['nullable', 'string'],
            'motivation'        => ['nullable', 'string'],
            'future_goals'      => ['nullable', 'string'],
        ];
    }
    
    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'headline' => $this->headline !== null ? trim($this->headline) : null,
            'profile_paragraph' => $this->profile_paragraph !== null ? trim($this->profile_paragraph) : null,
            'motivation' => $this->motivation !== null ? trim($this->motivation) : null,
            'future_goals' => $this->future_goals !== null ? trim($this->future_goals) : null,
        ]);
    }
}
