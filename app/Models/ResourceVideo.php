<?php

namespace App\Models;

/**
 * Class ResourceVideo
 *
 * Model representing predefined resource video options.
 *
 * @package App\Models
 */
class ResourceVideo extends BaseModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'resource_videos';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'video_url',
        'is_active',
        'status',
    ];
}
