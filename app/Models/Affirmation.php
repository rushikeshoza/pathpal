<?php declare(strict_types=1);

// app/Models/Affirmation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Affirmation model (admin-managed morning/evening content).
 *
 * Eloquent maintains created_at and updated_at (both columns exist; see migrations).
 */
class Affirmation extends BaseModel
{
    /**
     * @var string
     */
    protected $table = 'affirmations';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'background_image',
        'coach_id',
        'is_active',
        'timezone',
        'created_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
        'is_active' => 'boolean',
        'coach_id' => 'integer',
    ];

    /**
     * Optional linked coach.
     */
    public function coach(): BelongsTo
    {
        return $this->belongsTo(Coach::class, 'coach_id');
    }

    /**
     * Slots for this affirmation (admin-managed; affirmations are not deletable).
     */
    public function slots(): HasMany
    {
        return $this->hasMany(AffirmationSlot::class, 'affirmation_id');
    }
}

