<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class UserConnection extends BaseModel
{
    use HasFactory;

    protected $table = 'user_connections';

    // Connected_at is handled by DB default
    public $timestamps = false;

    protected $fillable = [
        'uuid',
        'user_one',
        'user_two',
        'connected_at',
    ];

    protected $casts = [
        'connected_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->uuid         = (string) Str::uuid();
            $model->connected_at = $model->connected_at ?? now();
        });
    }

    /**
     * Get the first user in the connection.
     */
    public function userOne()
    {
        return $this->belongsTo(User::class, 'user_one');
    }

    /**
     * Get the second user in the connection.
     */
    public function userTwo()
    {
        return $this->belongsTo(User::class, 'user_two');
    }
}
