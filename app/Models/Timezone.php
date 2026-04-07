<?php declare(strict_types=1);
// app/Models/Timezone.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Timezone
 *
 * Represents an IANA timezone identifier row used by admin workshop scheduling.
 */
class Timezone extends BaseModel
{
    /**
     * @var string
     */
    protected $table = 'timezones';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'abbreviation',
        'offset',
        'label',
    ];

    /**
     * @return HasMany
     */
    public function workshops(): HasMany
    {
        return $this->hasMany(Workshop::class, 'timezone_id');
    }
}
