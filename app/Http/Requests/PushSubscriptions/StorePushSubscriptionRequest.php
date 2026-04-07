<?php

namespace App\Http\Requests\PushSubscriptions;

use App\DTO\PushSubscriptions\StorePushSubscriptionData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the payload used to store or refresh a browser push subscription.
 */
class StorePushSubscriptionRequest extends FormRequest
{
    /**
     * Ensure only authenticated users can store push subscriptions.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Define the validation rules for the browser push subscription payload.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'endpoint' => ['required', 'string'],
            'keys.auth' => ['required', 'string'],
            'keys.p256dh' => ['required', 'string'],
        ];
    }

    /**
     * Convert validated request data into the DTO consumed by the service layer.
     *
     * @return StorePushSubscriptionData
     */
    public function toDto(): StorePushSubscriptionData
    {
        $validated = $this->validated();

        return new StorePushSubscriptionData(
            userId: (int) $this->user()->id,
            endpoint: (string) $validated['endpoint'],
            publicKey: (string) data_get($validated, 'keys.p256dh'),
            authToken: (string) data_get($validated, 'keys.auth'),
        );
    }
}
