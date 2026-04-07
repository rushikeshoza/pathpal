<?php

namespace App\Http\Requests\PushSubscriptions;

use App\DTO\PushSubscriptions\RemovePushSubscriptionData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the payload used to remove a browser push subscription.
 */
class RemovePushSubscriptionRequest extends FormRequest
{
    /**
     * Ensure only authenticated users can remove push subscriptions.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Define the validation rules for the browser push unsubscription payload.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'endpoint' => ['required', 'string'],
        ];
    }

    /**
     * Convert validated request data into the DTO consumed by the service layer.
     *
     * @return RemovePushSubscriptionData
     */
    public function toDto(): RemovePushSubscriptionData
    {
        $validated = $this->validated();

        return new RemovePushSubscriptionData(
            userId: (int) $this->user()->id,
            endpoint: (string) $validated['endpoint'],
        );
    }
}
