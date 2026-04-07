<?php declare(strict_types=1);

namespace App\Models;

use App\Models\Coach;
use App\Models\WorkshopBooking;
use App\Models\WorkshopCategory;
use App\Models\WorkshopReview;
use App\Models\Timezone;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Workshop
 *
 * Model representing a workshop.
 *
 * @package App\Models
 */
class Workshop extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'workshops';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'title',
        'description',
        'category_id',
        'coach_id',
        'workshop_fee',
        'start_time',
        'end_time',
        'max_capacity',
        'zoom_meeting_id',
        'zoom_join_url',
        'zoom_host_url',
        'zoom_password',
        'timezone',
        'timezone_id',
        'duration_minutes',
        'workshop_image_path',
        'pre_recorded_video_path',
        'recording_video_path',
        'is_featured',
        'status',
        'available_slots',
        'occupied_capacity',
        'recording_uploaded_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_time'            => 'datetime',
        'end_time'              => 'datetime',
        'is_featured'           => 'boolean',
        'recording_uploaded_at' => 'datetime',
        'created_at'            => 'datetime:Y-m-d h:i:s',
        'updated_at'            => 'datetime:Y-m-d h:i:s',
    ];

    /**
     * Get the coach associated with the workshop.
     */
    public function coach(): BelongsTo
    {
        return $this->belongsTo(Coach::class, 'coach_id');
    }

    /**
     * Get the category associated with the workshop.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(WorkshopCategory::class, 'category_id');
    }

    /**
     * Get the timezone associated with the workshop.
     */
    public function timezoneRef(): BelongsTo
    {
        return $this->belongsTo(Timezone::class, 'timezone_id');
    }

    /**
     * Get the bookings for the workshop.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(WorkshopBooking::class, 'workshop_id');
    }

    /**
     * Get the reviews for the workshop.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(WorkshopReview::class, 'workshop_id');
    }
}
