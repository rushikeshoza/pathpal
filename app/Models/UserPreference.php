<?php

namespace App\Models;

use App\Services\SuggestedProfileCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class UserPreference extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'user_id',
        'interested_in_gender',
        'relationship_type',
        'min_age',
        'max_age',
        'max_distance_km',
        'match_grief',
        'ethnicity',
        'religion',
        'education_level',
        'children',
        'pets',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'match_grief' => 'boolean',
        'children' => 'boolean',
        'pets' => 'boolean',
        'min_age' => 'integer',
        'max_age' => 'integer',
        'max_distance_km' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });

        static::saved(function (self $model) {
            app(SuggestedProfileCacheService::class)->flush($model->user_id);
        });

        static::deleted(function (self $model) {
            app(SuggestedProfileCacheService::class)->flush($model->user_id);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
