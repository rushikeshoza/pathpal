<?php

namespace App\Http\Requests\DirectMessages;

use Illuminate\Foundation\Http\FormRequest;

class LatestDirectMessagesRequest extends FormRequest
{
    /**
     * Ensure only authenticated users can fetch direct-message updates.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validate the cursor used to fetch messages incrementally.
     */
    public function rules(): array
    {
        return [
            'after_id' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
