<?php

namespace App\Http\Requests\DirectMessages;

use Illuminate\Foundation\Http\FormRequest;

class MarkDirectMessageSeenRequest extends FormRequest
{
    /**
     * Ensure only authenticated users can acknowledge direct messages.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validate the sender identifier for the seen marker.
     */
    public function rules(): array
    {
        return [
            'sender_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
