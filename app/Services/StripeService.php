<?php declare(strict_types=1);
// app/Services/StripeService.php

namespace App\Services;

use App\Contracts\StripeService as StripeServiceContract;
use App\Models\User;
use App\Models\Workshop;
use App\Models\SubscriptionPlan;
use App\Traits\HasPresignedUrls;
use Stripe\Checkout\Session;

/**
 * Class StripeService
 *
 * Service for interacting with Stripe API.
 *
 * @package App\Services
 */
class StripeService implements StripeServiceContract
{
    use HasPresignedUrls;

    private const STRIPE_CLASS = '\Stripe\Stripe';

    private const STRIPE_SESSION_CLASS = '\Stripe\Checkout\Session';

    /**
     * StripeService constructor.
     */
    public function __construct()
    {
        if (class_exists(self::STRIPE_CLASS)) {
            call_user_func([self::STRIPE_CLASS, 'setApiKey'], config('services.stripe.secret'));
        }
    }

    /**
     * Create a Stripe Checkout Session for a Workshop booking.
     *
     * @param User     $user
     * @param Workshop $workshop
     * @param string|null $returnUrl
     * @return Session
     */
    public function createWorkshopCheckoutSession(
        User $user,
        Workshop $workshop,
        ?string $returnUrl = null
    ): Session
    {
        $successUrl = route('frontend.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}';
        if ($returnUrl) {
            $successUrl .= '&return_url=' . urlencode($returnUrl);
        }

        return call_user_func([
            self::STRIPE_SESSION_CLASS,
            'create',
        ], $this->getWorkshopSessionParameters($user, $workshop, $successUrl));
    }

    /**
     * Get the parameters for a Workshop Checkout Session.
     *
     * @param User     $user
     * @param Workshop $workshop
     * @param string   $successUrl
     * @return array
     */
    private function getWorkshopSessionParameters(User $user, Workshop $workshop, string $successUrl): array
    {
        $productData = ['name' => $workshop->title];
        $imageUrl = $this->getWorkshopImageUrl($workshop);
        if ($imageUrl) {
            $productData['images'] = [$imageUrl];
        }

        $metadata = [
            'type' => 'workshop_booking',
            'user_id' => $user->id,
            'workshop_id' => $workshop->id,
        ];

        return [
            'customer_email' => $user->email,
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => $productData,
                    'unit_amount' => ($workshop->workshop_fee * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => route('frontend.stripe.cancel'),
            'allow_promotion_codes' => false,
            'payment_intent_data' => ['metadata' => $metadata],
            'metadata' => $metadata,
        ];
    }

    /**
     * Get the pre-signed URL for the workshop coach's profile image.
     *
     * @param  Workshop  $workshop
     * @return string|null
     */
    private function getWorkshopImageUrl(Workshop $workshop): ?string
    {
        $coach = $workshop->coach;
        if ($coach && !empty($coach->profile_image)) {
            return $this->getPresignedUrl($coach->profile_image);
        }

        return null;
    }

    /**
     * Create a Stripe Checkout Session for a Subscription Plan.
     *
     * @param User             $user
     * @param SubscriptionPlan $plan
     * @param string|null      $returnUrl
     * @return Session
     */
    public function createSubscriptionCheckoutSession(
      User             $user,
      SubscriptionPlan $plan,
      ?string          $returnUrl = null
    ): object {
        $successUrl = route('frontend.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}';
        if ($returnUrl) {
            $successUrl .= '&return_url=' . urlencode($returnUrl);
        }

        $payload = [
            'customer_email' => $user->email,
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price' => $plan->stripe_price_id,
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'success_url' => $successUrl,
            'cancel_url' => route('frontend.stripe.cancel'),
            'allow_promotion_codes' => (bool) config('subscription_plans.checkout_allow_promotion_codes', true),
            'metadata' => [
                'type' => 'subscription_purchase',
                'user_id' => $user->id,
                'plan_id' => $plan->id,
            ],
        ];

        $couponId = trim((string) ($plan->stripe_coupon_id ?? ''));
        if ($couponId !== '') {
            $payload['discounts'] = [['coupon' => $couponId]];
        }

        return call_user_func([
            self::STRIPE_SESSION_CLASS,
            'create',
        ], $payload);
    }

    /**
     * Retrieve a Stripe Checkout Session by its ID.
     *
     * @param  string  $sessionId
     * @return Session
     */
    public function getCheckoutSession(string $sessionId): Session
    {
        return call_user_func([
            self::STRIPE_SESSION_CLASS,
            'retrieve',
        ], $sessionId);
    }
}
