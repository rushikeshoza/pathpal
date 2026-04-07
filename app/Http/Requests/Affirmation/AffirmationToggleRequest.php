<?php declare(strict_types=1);

// app/Http/Requests/Affirmation/AffirmationToggleRequest.php

namespace App\Http\Requests\Affirmation;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Toggle affirmation visibility (is_active).
 */
class AffirmationToggleRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'is_active' => 'required|boolean',
        ];
    }
}
