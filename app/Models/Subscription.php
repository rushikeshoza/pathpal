<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class User
 *
 * Model representing a user.
 *
 * @package App\Models
 */
class Subscription extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'subscriptions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string> The mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'validity',
        'trial_plan',
        'start_date',
        'end_date',
        'discount',
        'price',
        'description',
        'status'
    ];
}
