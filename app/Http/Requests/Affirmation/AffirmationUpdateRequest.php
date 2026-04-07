<?php

declare(strict_types=1);

// app/Http/Requests/Affirmation/AffirmationUpdateRequest.php

namespace App\Http\Requests\Affirmation;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update seeded affirmation config (not type, not is_active — use toggle endpoint).
 */
class AffirmationUpdateRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $coachId = $this->input('coach_id');
        $timezone = $this->input('timezone');

        $this->merge([
            'coach_id' => $coachId === '' || $coachId === null ? null : $coachId,
            'timezone' => $timezone === '' || $timezone === null ? null : $timezone,
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'background_image' => 'nullable|image|max:2048',
            'coach_id' => 'nullable|integer|exists:coaches,id',
            'timezone' => ['nullable', 'string', 'timezone'],
        ];
    }
}
