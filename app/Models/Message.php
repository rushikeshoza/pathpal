<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'room',
        'body',
    ];

    /**
     * @return BelongsTo<User, Message>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
