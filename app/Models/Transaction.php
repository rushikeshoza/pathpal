<?php declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Transaction
 *
 * Model representing a payment transaction.
 *
 * @package App\Models
 */
class Transaction extends BaseModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'transactions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'payment_type',
        'subscription_id',
        'workshop_booking_id',
        'stripe_payment_intent_id',
        'stripe_charge_id',
        'amount',
        'currency',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'payment_type' => PaymentTypeEnum::class,
        'status' => PaymentStatusEnum::class,
        'amount' => 'decimal:2',
        'created_at' => 'datetime:Y-m-d h:i:s',
    ];

    /**
     * Indicates if the model should be timestamped.
     * Transaction table only has created_at from migration.
     *
     * @var bool
     */
    // We don't have updated_at in migration
    public $timestamps = false;

    /**
     * Get the user associated with the transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the user subscription associated with the transaction.
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(UserSubscription::class, 'subscription_id');
    }

    /**
     * Get the workshop booking associated with the transaction.
     */
    public function workshopBooking(): BelongsTo
    {
        return $this->belongsTo(WorkshopBooking::class, 'workshop_booking_id');
    }
}
