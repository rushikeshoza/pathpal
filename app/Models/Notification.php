<?php declare(strict_types=1);
// app/Models/Notification.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Notification
 *
 * Model for storing custom database notifications.
 *
 * @package App\Models
 * @property int $id
 * @property string $uuid
 * @property int $user_id
 * @property int $notification_type_id
 * @property int|null $actor_id
 * @property array $data
 * @property bool $is_read
 * @property \Illuminate\Support\Carbon|null $read_at
 */
class Notification extends BaseModel
{
    /**
     * @var bool
     */
    public $timestamps = false;

    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'notification_type_id',
        'actor_id',
        'data',
        'is_read',
        'read_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'data'    => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Get the user that owns the notification.
     *
     * @return BelongsTo<User, Notification>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the type of the notification.
     *
     * @return BelongsTo<NotificationType, Notification>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(NotificationType::class, 'notification_type_id');
    }
}
