<?php declare(strict_types=1);

// app/Http/Requests/Community/ReportUserRequest.php

namespace App\Http\Requests\Community;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the report-user payload.
 */
class ReportUserRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'message' => [
                'required',
                'string',
                'max:1000',
                'regex:/^[^<>]*$/',
            ],
        ];
    }


    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'message.required' => 'Please provide a brief overview of the issue.',
            'message.regex'    => 'HTML tags and special script characters are not allowed.',
        ];
    }

}
