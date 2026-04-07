<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class UserSubscription
 *
 * Model representing a user's subscription.
 *
 * @package App\Models
 */
class UserSubscription extends BaseModel
{
    /**
     * The database connection name for the model.
     *
     * @var string
     */
    protected $connection = 'pgsql';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_subscriptions';


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string> The mass assignable attributes.
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'plan_id',
        'stripe_customer_id',
        'current_period_start',
        'current_period_end',
        'free_workshops_used',
        'subscription_plan_id',
        'stripe_subscription_id',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string> The casted attributes.
     */
    protected $casts = [
        'current_period_start' => 'datetime',
        'current_period_end' => 'datetime',
        'created_at' => 'datetime:Y-m-d h:i:s',
        'updated_at' => 'datetime:Y-m-d h:i:s',
        'free_workshops_used' => 'integer',
    ];

    /**
     * Get the user that owns the subscription.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subscription plan.
     */
    public function subscriptionPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }
}
