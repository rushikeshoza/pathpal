<?php declare(strict_types=1);

// app/Http/Requests/AffirmationSlot/AffirmationSlotPreviewRequest.php

namespace App\Http\Requests\AffirmationSlot;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Bulk-generate slot preview (no persistence).
 */
class AffirmationSlotPreviewRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'affirmation_id' => 'required|integer|exists:affirmations,id',
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
            'daily_start_time' => 'required|date_format:H:i',
            'daily_end_time' => 'required|date_format:H:i',
            'duration_minutes' => AffirmationSlotRules::DURATION_MINUTES,
        ];
    }
}
