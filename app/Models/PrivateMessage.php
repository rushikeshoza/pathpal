<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Represents one persisted direct message exchanged between two users.
 */
class PrivateMessage extends BaseModel
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'body',
        'read_at',
        'attachments',
        'uuid',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'read_at'     => 'datetime',
        'created_at'  => 'datetime',
        'attachments' => 'array',
    ];

    /**
     * Assign a UUID when the message is first created.
     */
    protected static function booted(): void
    {
        static::creating(function (self $message): void {
            if ($message->uuid === null || $message->uuid === '') {
                $message->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the user who sent the message.
     *
     * @return BelongsTo<User, PrivateMessage>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the user who receives the message.
     *
     * @return BelongsTo<User, PrivateMessage>
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
