<?php

namespace App\Models;

use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

abstract class BaseModel extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string> The casted attributes.
     */
    protected $casts = [
        'created_at' => 'datetime:Y-m-d h:i:s',
        'updated_at' => 'datetime:Y-m-d h:i:s',
    ];
    /**
     * Purpose to generate uuid when create
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Check if 'uuid' column exists in the table
            if (Schema::hasColumn($model->getTable(), 'uuid')) {
                // Generate UUID and populate the 'uuid' column
                $model->uuid = Str::uuid();
            }
        });
    }
}
