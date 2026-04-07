<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class WorkshopReview
 *
 * Model representing a workshop review.
 *
 * @package App\Models
 */
class WorkshopReview extends BaseModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'workshop_reviews';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'workshop_id',
        'user_id',
        'enjoyed',
        'coach_rating',
        'stream_quality',
        'created_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime:Y-m-d h:i:s',
    ];

    /**
     * Get the workshop associated with the review.
     */
    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class, 'workshop_id');
    }

    /**
     * Build the SQL expression used for workshop rating calculation.
     *
     * Only `coach_rating` is used for the workshop rating average.
     *
     * @param string $tablePrefix SQL table prefix, e.g. "wr." (optional).
     * @return string
     */
    public static function perReviewAverageRatingSql(string $tablePrefix = ''): string
    {
        $prefix = $tablePrefix !== '' ? rtrim($tablePrefix, '.') . '.' : '';

        return '(' . $prefix . 'coach_rating)';
    }

    /**
     * Calculate this review's average rating (in PHP).
     *
     * @return float|null Returns null when `coach_rating` is missing.
     */
    public function perReviewAverageRating(): ?float
    {
        return $this->coach_rating !== null ? (float) $this->coach_rating : null;
    }
}
