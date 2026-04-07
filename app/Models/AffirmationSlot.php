<?php declare(strict_types=1);

// app/Models/AffirmationSlot.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Slot under a seeded morning/evening affirmation.
 */
class AffirmationSlot extends BaseModel
{
    /**
     * @var string
     */
    protected $table = 'affirmation_slots';

    /**
     * @var bool
     */
    public $timestamps = false;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'affirmation_id',
        'start_time',
        'end_time',
        'duration_minutes',
        'slot_type',
        'video_url',
        'live_meeting_url',
        'zoom_meeting_id',
        'zoom_host_url',
        'zoom_password',
        'timezone',
        'status',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'affirmation_id' => 'integer',
        'duration_minutes' => 'integer',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * Parent affirmation.
     */
    public function affirmation(): BelongsTo
    {
        return $this->belongsTo(Affirmation::class, 'affirmation_id');
    }
}
