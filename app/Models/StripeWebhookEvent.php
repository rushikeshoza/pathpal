<?php declare(strict_types=1);
// app/Models/StripeWebhookEvent.php

namespace App\Models;

/**
 * Class StripeWebhookEvent
 *
 * Model for storing Stripe webhook events for idempotency and debugging.
 *
 * @package App\Models
 */
class StripeWebhookEvent extends BaseModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'stripe_webhook_events';

    /**
     * Disable updated_at column as it does not exist in the table.
     */
    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'stripe_event_id',
        'event_type',
        'payload',
        'processed',
        'processed_at',
        'error_message',
        'stripe_subscription_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'payload' => 'array',
        'created_at' => 'datetime:Y-m-d h:i:s',
    ];
}
