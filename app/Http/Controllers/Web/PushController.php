<?php

namespace App\Http\Controllers\Web;

use App\Http\Requests\PushSubscriptions\RemovePushSubscriptionRequest;
use App\Http\Requests\PushSubscriptions\StorePushSubscriptionRequest;
use App\Services\PushSubscriptionService;
use Illuminate\Http\JsonResponse;

/**
 * Stores and removes browser push subscriptions for the authenticated user.
 */
class PushController extends FrontendBaseController
{
    /**
     * Inject the service that coordinates push-subscription workflows.
     *
     * @param PushSubscriptionService $pushSubscriptionService
     */
    public function __construct(
        private readonly PushSubscriptionService $pushSubscriptionService,
    ) {
    }

    /**
     * Persist or refresh the current browser push subscription.
     *
     * @param StorePushSubscriptionRequest $request
     * @return JsonResponse
     */
    public function subscribe(StorePushSubscriptionRequest $request): JsonResponse
    {
        $this->pushSubscriptionService->subscribe($request->toDto());

        return response()->json(['success' => true]);
    }

    /**
     * Remove the current browser push subscription for the authenticated user.
     *
     * @param RemovePushSubscriptionRequest $request
     * @return JsonResponse
     */
    public function unsubscribe(RemovePushSubscriptionRequest $request): JsonResponse
    {
        $this->pushSubscriptionService->unsubscribe($request->toDto());

        return response()->json(['success' => true]);
    }
}
