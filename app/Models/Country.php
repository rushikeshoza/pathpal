<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'countries';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string> The mass assignable attributes.
     */
    protected $fillable = ["name", "code", "status"];

    /**
     * purpose to generate uuid when create
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($country) {
            $country->states()->delete();
            $country->cities()->delete();
        });
    }

    /**
     * Defining a relationship with state model
     */
    public function states(): HasMany
    {
        return $this->hasMany(State::class);
    }


    /**
     * Defining a relationship with city model
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }
}
