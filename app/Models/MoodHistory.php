<?php declare(strict_types=1);

// app/Models/MoodHistory.php

namespace App\Models;

use App\Enums\MoodEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MoodHistory extends BaseModel
{
    /**
     * @var string
     */
    protected $table = 'mood_history';

    /**
     * @var bool
     */
    public const CREATED_AT = 'created_at';

    public const UPDATED_AT = null;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'mood',
        'mood_date',
        'note',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'mood_date' => 'date:Y-m-d',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'mood' => MoodEnum::class,
    ];

    /**
     * @return BelongsTo<User, MoodHistory>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

