<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class State extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'states';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string> The mass assignable attributes.
     */
    protected $fillable = ["name", "code", "status", "country_id"];

    /**
     * purpose to generate uuid when create
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($state) {
            $state->cities()->delete();
        });
    }

    /**
     * Defining a relationship with country model
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Defining a relationship with state model
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }
}
