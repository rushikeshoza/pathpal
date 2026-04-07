<?php

namespace App\Http\Requests\DirectMessages;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDirectMessageStatusRequest extends FormRequest
{
    /**
     * Ensure only authenticated users can update DM statuses.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validate the conversation sender and receipt payload.
     */
    public function rules(): array
    {
        return [
            'sender_id' => ['required', 'integer', 'exists:users,id'],
            'status' => ['required', 'string', 'in:delivered,seen'],
            'message_ids' => ['nullable', 'array'],
            'message_ids.*' => ['integer'],
        ];
    }
}
