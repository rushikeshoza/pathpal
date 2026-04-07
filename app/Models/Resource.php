<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Resource
 *
 * Model representing a resource record.
 *
 * @package App\Models
 */
class Resource extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'resources';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'category_id',
        'section_id',
        'resource_type',
        'display_image_path',
        'resource_video_id',
        'workshop_id',
        'published_at',
        'is_featured',
        'is_published',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ResourceCategory::class, 'category_id', 'id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(ResourceSection::class, 'section_id', 'id');
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class, 'workshop_id', 'id');
    }

    public function resourceVideo(): BelongsTo
    {
        return $this->belongsTo(ResourceVideo::class, 'resource_video_id', 'id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(ResourceMedia::class, 'resource_id', 'id');
    }

    /**
     * Users who have recently viewed this resource.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<User, Resource>
     */
    public function viewedByUsers(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'recently_viewed_resources')
            ->withPivot('viewed_at');
    }
}
