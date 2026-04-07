<?php declare(strict_types=1);

// app/Contracts/StripeService.php

namespace App\Contracts;

use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Workshop;
use Stripe\Checkout\Session;

/**
 * Contract for Stripe checkout and session operations.
 */
interface StripeService
{
    /**
     * Create a Stripe Checkout Session for a Workshop booking.
     *
     * @param User      $user
     * @param Workshop  $workshop
     * @param string|null $returnUrl
     * @return Session
     */
    public function createWorkshopCheckoutSession(
        User $user,
        Workshop $workshop,
        ?string $returnUrl = null
    ): Session;

    /**
     * Create a Stripe Checkout Session for a Subscription Plan.
     *
     * @param User             $user
     * @param SubscriptionPlan $plan
     * @param string|null      $returnUrl
     * @return object
     */
    public function createSubscriptionCheckoutSession(
        User             $user,
        SubscriptionPlan $plan,
        ?string $returnUrl = null
    ): object;

    /**
     * Retrieve a Stripe Checkout Session by its ID.
     *
     * @param string $sessionId Stripe Checkout Session id.
     * @return Session
     */
    public function getCheckoutSession(string $sessionId): Session;
}
