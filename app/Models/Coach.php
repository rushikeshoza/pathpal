<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * Class Coach
 *
 * Model representing a coach.
 *
 * @package App\Models
 */
class Coach extends BaseModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'coaches';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'coach_name',
        'bio',
        'specialities',
        'profile_image',
        'average_rating',
        'is_active',
        'status',
    ];

    /**
     * Get the coach's full name.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return (string) $this->coach_name;
    }

    /**
     * Get the specialities for the coach.
     */
    public function specialities(): BelongsToMany
    {
        return $this->belongsToMany(Speciality::class, 'coach_specialities', 'coach_id', 'speciality_id');
    }

    /**
     * Get workshops assigned to the coach.
     */
    public function workshops(): HasMany
    {
        return $this->hasMany(Workshop::class, 'coach_id');
    }

    /**
     * Get workshop reviews through coach workshops.
     */
    public function workshopReviews(): HasManyThrough
    {
        return $this->hasManyThrough(
            WorkshopReview::class,
            Workshop::class,
            'coach_id',
            'workshop_id',
            'id',
            'id'
        );
    }
}
