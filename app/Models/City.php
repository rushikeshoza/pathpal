<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'cities';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string> The mass assignable attributes.
     */
    protected $fillable = ["name", "code", "status", "state_id", "country_id", "latitude", "longitude"];

    /**
     * Defining the relationship with state model
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Defining the relationship with country model
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
