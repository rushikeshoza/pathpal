<?php declare(strict_types=1);
// app/Models/WorkshopAlert.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class WorkshopAlert
 *
 * Stores user subscriptions for workshop availability alerts.
 *
 * @package App\Models
 * @property int $id
 * @property int $user_id
 * @property string $alert_type
 * @property \Illuminate\Support\Carbon|null $subscribed_at
 * @property int|null $last_notified_workshop_id
 * @property \Illuminate\Support\Carbon|null $last_notified_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class WorkshopAlert extends BaseModel
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'alert_type',
        'subscribed_at',
        'last_notified_workshop_id',
        'last_notified_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'subscribed_at'   => 'datetime',
        'last_notified_at' => 'datetime',
    ];

    /**
     * Get the user that owns the alert subscription.
     *
     * @return BelongsTo<User, WorkshopAlert>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
