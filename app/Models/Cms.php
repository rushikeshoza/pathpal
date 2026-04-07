<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Cms extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'cms';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string> The mass assignable attributes.
     */
    protected $fillable = [
        "title",
        "slug",
        "status",
        "content",
        "meta_title",
        "meta_keywords",
        "meta_description",
    ];
}
