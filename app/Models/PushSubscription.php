<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Stores one browser push subscription for a specific authenticated user.
 */
class PushSubscription extends BaseModel
{
    /**
     * @var list<string>
     */
    protected $fillable = ['user_id', 'endpoint', 'public_key', 'auth_token', 'uuid'];

    /**
     * Assign a UUID when the subscription is first created.
     */
    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if ($model->uuid === null || $model->uuid === '') {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the owner of the stored push subscription.
     *
     * @return BelongsTo<User, PushSubscription>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
