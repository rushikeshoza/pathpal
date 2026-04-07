<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class WorkshopCategory
 *
 * Model representing a workshop category.
 *
 * @package App\Models
 */
class WorkshopCategory extends BaseModel
{
    use SoftDeletes;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'workshop_categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'status',
    ];

    /**
     * Get the workshops under this category.
     */
    public function workshops(): HasMany
    {
        return $this->hasMany(Workshop::class, 'category_id');
    }
}
