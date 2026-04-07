<?php declare(strict_types=1);
// app/Services/WebhookService.php

namespace App\Services;

use App\Contracts\IWebhookService;
use App\Contracts\IWorkshopBookingService;
use App\Repositories\Frontend\WebhookRepository;
use App\Models\SubscriptionPlan;
use App\Repositories\Frontend\UserSubscriptionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class WebhookService
 *
 * Service for processing Stripe webhook events.
 *
 * @package App\Services
 */
class WebhookService implements IWebhookService
{
    /** @var IWorkshopBookingService */
    private IWorkshopBookingService $workshopBookingService;

    /** @var WebhookRepository */
    private WebhookRepository $webhookRepository;

    /** @var UserSubscriptionRepository */
    private UserSubscriptionRepository $userSubscriptionRepository;

    /**
     * WebhookService constructor.
     *
     * @param IWorkshopBookingService    $workshopBookingService
     * @param WebhookRepository          $webhookRepository
     * @param UserSubscriptionRepository $userSubscriptionRepository
     */
    public function __construct(
        IWorkshopBookingService $workshopBookingService,
        WebhookRepository $webhookRepository,
        UserSubscriptionRepository $userSubscriptionRepository
        )
    {
        $this->workshopBookingService = $workshopBookingService;
        $this->webhookRepository = $webhookRepository;
        $this->userSubscriptionRepository = $userSubscriptionRepository;
    }

    /**
     * Fulfill a workshop booking from a Stripe session.
     *
     * @param  array  $session
     * @return void
     */
    public function fulfillWorkshopBooking(array $session): void
    {
        $metadata = $session['metadata'] ?? [];
        $userId = (int)($metadata['user_id'] ?? 0);
        $workshopId = (int)($metadata['workshop_id'] ?? 0);

        if (!$userId || !$workshopId) {
            Log::error('Missing metadata in Stripe session/intent for workshop booking.', $session);
            return;
        }

        try {
            $this->workshopBookingService->fulfillBooking(
                $userId,
                $workshopId,
                $session['payment_intent'] ?? ($session['id'] ?? ''),
                (float)(($session['amount_total'] ?? ($session['amount_received'] ?? 0)) / 100),
                $session['id'] ?? null,
                $session['customer'] ?? null
            );
        } catch (Throwable $th) {
            Log::error('Workshop fulfillment failed in webhook: ' . $th->getMessage());
        }
    }

    /**
     * Fulfill a subscription purchase.
     *
     * @param  int    $userId
     * @param  int    $planId
     * @param  array  $session
     * @return void
     */
    public function fulfillSubscription(int $userId, int $planId, array $session): void
    {
        try {
            DB::transaction(function () use ($userId, $planId, $session) {
                // Validate the plan exists (Service Logic)
                SubscriptionPlan::findOrFail($planId);

                $this->userSubscriptionRepository->fulfillSubscription($userId, $planId, $session);
            });

            Log::info("Subscription fulfilled for User ID: " . (string)$userId . ", Plan ID: " . (string)$planId);
        } catch (Throwable $th) {
            Log::error('Subscription fulfillment failed in webhook: ' . $th->getMessage());
        }
    }

    /**
     * Fulfill a subscription purchase from a Stripe session.
     *
     * @param  array  $session
     * @return void
     */
    public function fulfillSubscriptionPurchase(array $session): void
    {
        $metadata = $session['metadata'] ?? [];
        $userId = (int)($metadata['user_id'] ?? 0);
        $planId = (int)($metadata['plan_id'] ?? 0);

        if (!$userId || !$planId) {
            Log::error('Missing metadata in Stripe session for subscription purchase.', $session);
            return;
        }

        $this->fulfillSubscription($userId, $planId, $session);
    }

    /**
     * Process a raw Stripe event.
     *
     * @param  array  $eventData
     * @return void
     */
    public function processEvent(array $eventData): void
    {
        $eventType = $eventData['type'] ?? '';
        $eventId = $eventData['id'] ?? null;

        if (!$eventId) {
            Log::error('Stripe webhook event missing ID.');
            return;
        }

        // 1. Check if event has already been processed (Idempotency)
        $existingEvent = $this->webhookRepository->findByStripeEventId($eventId);
        if ($existingEvent && $existingEvent->processed) {
            Log::info("Stripe event already processed: " . $eventId);
            return;
        }

        // 2. Log the incoming event if it doesn't exist
        if (!$existingEvent) {
            $this->webhookRepository->create([
                'stripe_event_id' => $eventId,
                'event_type' => $eventType,
                'payload' => $eventData,
                'processed' => false,
            ]);
        }

        try {
            switch ($eventType) {
                case 'checkout.session.completed':
                    $session = $eventData['data']['object'] ?? [];

                    // Update the webhook event with subscription ID if present
                    if (!empty($session['subscription'])) {
                        $this->webhookRepository->updateByStripeEventId($eventId, [
                            'stripe_subscription_id' => $session['subscription'],
                        ]);
                    }

                    $this->handleCheckoutSessionCompleted($session);
                    break;

                case 'payment_intent.succeeded':
                    // We rely on checkout.session.completed for fulfillment.
                    // payment_intent.succeeded is logged to the database (via step 2 above) for auditing.
                    break;

                default:
                    Log::info('Unhandled Stripe event type: ' . $eventType);
            }

            // Mark as processed
            $this->webhookRepository->updateByStripeEventId($eventId, [
                'processed' => true,
                'processed_at' => now(),
            ]);
        } catch (Throwable $th) {
            // Log error to the event record
            $this->webhookRepository->updateByStripeEventId($eventId, [
                'error_message' => $th->getMessage(),
            ]);
            Log::error('Failed to process Stripe event: ' . $th->getMessage());
        }
    }

    /**
     * Handle checkout.session.completed event.
     *
     * @param  array  $session
     * @return void
     */
    private function handleCheckoutSessionCompleted(array $session): void
    {
        $metadata = $session['metadata'] ?? [];
        $type = $metadata['type'] ?? '';

        if ($type === 'workshop_booking') {
            $this->fulfillWorkshopBooking($session);
        } elseif ($type === 'subscription_purchase') {
            $this->fulfillSubscriptionPurchase($session);
        } else {
            Log::info('Unhandled Stripe session.completed type: ' . $type);
        }
    }
}
