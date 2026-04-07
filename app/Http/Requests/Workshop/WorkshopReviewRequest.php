<?php declare(strict_types=1);
// app/Http/Requests/Workshop/WorkshopReviewRequest.php

namespace App\Http\Requests\Workshop;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class WorkshopReviewRequest
 *
 * Handles validation for workshop review submission.
 *
 * @package App\Http\Requests\Workshop
 */
class WorkshopReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'workshop_uuid'  => ['required', 'string', 'exists:workshops,uuid'],
            'coach_rating'   => ['required', 'integer', 'min:1', 'max:5'],
            'stream_quality' => ['required', 'integer', 'min:1', 'max:5'],
            'enjoyed'        => ['nullable', 'string'],
            'email'          => ['nullable', 'email'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'workshop_uuid.exists' => __('workshop.messages.not_found'),
        ];
    }
}
