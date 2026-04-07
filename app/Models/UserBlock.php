<?php declare (strict_types = 1);

// app/Models/UserBlock.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Represents a block relationship between two users.
 *
 * @property int    $id
 * @property string $uuid
 * @property int    $blocker_user_id
 * @property int    $blocked_user_id
 */
class UserBlock extends BaseModel
{
    public const UPDATED_AT = null;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_blocks';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'blocker_user_id',
        'blocked_user_id',
    ];

    /**
     * Get the user who created the block.
     *
     * @return BelongsTo<User, UserBlock>
     */
    public function blocker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocker_user_id');
    }

    /**
     * Get the user who was blocked.
     *
     * @return BelongsTo<User, UserBlock>
     */
    public function blockedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocked_user_id');
    }
}
