<?php declare(strict_types=1);
// app/Models/SubscriptionPlan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class SubscriptionPlan
 *
 * Model representing a subscription plan.
 *
 * @package App\Models
 */
class SubscriptionPlan extends BaseModel
{
    private const CAST_DECIMAL_TWO_PLACES = 'decimal:2';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'subscription_plans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'name',
        'slug',
        'stripe_product_id',
        'stripe_price_id',
        'stripe_coupon_id',
        'price',
        'final_price',
        'discount_type',
        'discount_value',
        'billing_interval',
        'free_workshops',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime:Y-m-d h:i:s',
        'updated_at' => 'datetime:Y-m-d h:i:s',
        'price' => self::CAST_DECIMAL_TWO_PLACES,
        'final_price' => self::CAST_DECIMAL_TWO_PLACES,
        'discount_value' => self::CAST_DECIMAL_TWO_PLACES,
        'is_active' => 'boolean',
    ];

    /**
     * Get the subscriptions for this plan.
     */
    public function userSubscriptions(): HasMany
    {
        return $this->hasMany(UserSubscription::class, 'subscription_plan_id');
    }
}
