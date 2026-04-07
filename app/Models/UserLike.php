<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class UserLike extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'user_likes';

    public $timestamps = false;

    protected $fillable = [
        'uuid',
        'sender',
        'receiver',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->uuid       = (string) Str::uuid();
            $model->created_at = $model->created_at ?: now();
        });
    }

    /**
     * Get the user who sent the like.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, UserLike>
     */
    public function senderUser()
    {
        return $this->belongsTo(User::class, 'sender');
    }

    /**
     * Get the user who received the like.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, UserLike>
     */
    public function receiverUser()
    {
        return $this->belongsTo(User::class, 'receiver');
    }
}
