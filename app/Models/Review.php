<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Review
 *
 * Model representing a review.
 *
 * @package App\Models
 */
class Review extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'reviews';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string> The mass assignable attributes.
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'mobile_number',
        'email',
        'ratings',
        'review',
        'status'
    ];
}
