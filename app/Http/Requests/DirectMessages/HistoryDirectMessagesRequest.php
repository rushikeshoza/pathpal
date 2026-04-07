<?php

namespace App\Http\Requests\DirectMessages;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the cursor used to fetch older direct messages.
 */
class HistoryDirectMessagesRequest extends FormRequest
{
    /**
     * Ensure only authenticated users can fetch direct-message history.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validate the cursor used to fetch older direct messages.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'before_id' => ['required', 'integer', 'min:1'],
        ];
    }
}
