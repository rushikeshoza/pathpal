<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Enquiry extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'enquiries';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string> The mass assignable attributes.
     */
    protected $fillable = [
        "name",
        "email",
        "subject",
        "message",
        "status"
    ];
}
