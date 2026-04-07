<?php

declare(strict_types=1);

namespace App\Http\Requests\Web\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates delete-photo requests during onboarding.
 */
final class Step3PhotoDeleteRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'position' => ['required', 'integer', 'min:1', 'max:6'],
        ];
    }
}
