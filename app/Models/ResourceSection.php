<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class ResourceSection
 *
 * Model representing a resource section.
 *
 * @package App\Models
 */
class ResourceSection extends BaseModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'resource_sections';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'resource_type',
        'is_active',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ResourceCategory::class, 'category_id', 'id');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class, 'section_id', 'id');
    }

}
