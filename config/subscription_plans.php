<?php declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Admin-visible subscription plans (slug allow-list)
    |--------------------------------------------------------------------------
    |
    | Only these slugs may be listed or edited in admin. Backend must match DB slug.
    |
    */

    'admin_allowed_slugs' => [
        'evergreen',
        'white-glove',
    ],

    /*
    |--------------------------------------------------------------------------
    | Stripe recurring prices & coupons
    |--------------------------------------------------------------------------
    */

    'stripe_currency' => env('STRIPE_SUBSCRIPTION_CURRENCY', 'usd'),

    'stripe_coupon_duration' => env('STRIPE_SUBSCRIPTION_COUPON_DURATION', 'forever'),

    'stripe_price_nickname_max_length' => 120,

    'stripe_coupon_name_max_length' => 40,

    /**
     * When true, customers may enter additional Stripe promotion codes at Checkout.
     */
    'checkout_allow_promotion_codes' => env('STRIPE_CHECKOUT_ALLOW_PROMOTION_CODES', true),

    'minor_unit_multiplier' => 100,

    'price_min' => 0.01,

    'price_max' => 99999.99,

    /**
     * Max digits in the whole-number (USD) part of base price and fixed discounts (e.g. 99999.99 → 5).
     */
    'usd_money_max_whole_number_digits' => 5,

    'minimum_final_price_usd' => 0.01,

    /**
     * Whole percent off allowed when discount type is percent (inclusive).
     */
    'percent_discount_min' => 1,

    'percent_discount_max' => 100,
];
