<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class ResourceCategory
 *
 * Model representing a resource category.
 *
 * @package App\Models
 */
class ResourceCategory extends BaseModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'resource_categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'is_active',
        'status',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(ResourceSection::class, 'category_id', 'id');
    }
}
