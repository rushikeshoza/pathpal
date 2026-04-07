<?php declare(strict_types=1);
// app/Contracts/IWebhookService.php

namespace App\Contracts;

/**
 * Interface IWebhookService
 *
 * Contract for processing webhooks.
 *
 * @package App\Contracts
 */
interface IWebhookService
{
    /**
     * Fulfill a workshop booking from a Stripe session.
     *
     * @param array $session
     * @return void
     */
    public function fulfillWorkshopBooking(array $session): void;

    /**
     * Fulfill a subscription purchase from a Stripe session.
     *
     * @param array $session
     * @return void
     */
    public function fulfillSubscriptionPurchase(array $session): void;

    /**
     * Process a raw Stripe event.
     *
     * @param array $eventData
     * @return void
     */
    public function processEvent(array $eventData): void;
}
