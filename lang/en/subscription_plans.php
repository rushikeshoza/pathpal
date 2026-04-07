<?php declare(strict_types=1);

return [
    'edit_title' => 'Edit plan pricing',
    'fields' => [
        'price' => 'Base price (USD)',
        'final_price' => 'Final price after discount',
        'discount_type' => 'Discount type',
        'discount_value' => 'Discount value',
        'benefits' => 'Benefits',
    ],
    'columns' => [
        'plan_name' => 'Plan name',
        'slug' => 'Slug',
        'pricing' => 'Pricing',
        'benefits' => 'Benefits',
    ],
    'discount_types' => [
        'none' => 'None',
        'percent' => 'Percent off',
        'fixed' => 'Fixed amount off (USD)',
    ],
    'hints' => [
        'discount_percent' => 'Whole percent (:min–:max). Stripe applies a new coupon when pricing changes.',
        'discount_fixed' => 'Fixed USD off per billing period. Must be less than base price.',
        'stripe_price' => 'Saving updates Stripe only when pricing or discount changes; existing subscribers keep their current price.',
    ],
    'actions' => [
        'save' => 'Save pricing',
        'back' => 'Back to list',
        'edit_pricing' => 'Edit pricing',
    ],
    'messages' => [
        'updated' => 'Subscription plan pricing was updated. New Stripe Price and coupon (if any) are active for new checkouts.',
        'unchanged' => 'No pricing changes were detected.',
    ],
    'validation' => [
        'usd_whole_digits' => 'The :attribute may have at most :max whole-number digits before cents (e.g. up to 99,999.99).',
        'price_required' => 'Enter a base price.',
        'price_numeric' => 'Base price must be a valid number.',
        'price_between' => 'Base price must be between :min and :max USD.',
        'discount_value_required' => 'Enter a discount value for the selected discount type.',
        'discount_value_numeric' => 'Discount value must be a valid number.',
        'discount_fixed_between' => 'Fixed discount must be between :min and :max USD.',
        'discount_percent_min' => 'Percent discount must be at least :min.',
        'discount_percent_max' => 'The discount value must not be greater than :max.',
        'discount_percent_whole' => 'Percent discount must be a whole number (no decimals).',
    ],
    'errors' => [
        'plan_not_found' => 'That subscription plan was not found or is not editable.',
        'missing_stripe_product' => 'This plan has no Stripe product id configured; cannot sync pricing.',
        'fixed_discount_too_large' => 'Fixed discount must be less than the base price.',
        'final_below_minimum' => 'The resulting price after discount is too low. Reduce the discount.',
    ],
];
