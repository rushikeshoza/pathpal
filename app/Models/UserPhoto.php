<?php declare(strict_types=1);

// app/Models/UserPhoto.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * UserPhoto model — stores a user's uploaded photos (name + path on S3).
 */
class UserPhoto extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    /** @var array<int, string> */
    protected $fillable = [
        'uuid',
        'user_id',
        'name',
        'path',
        'position',
        'is_profile_picture',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * @return void
     */
    protected static function booted(): void
    {
        static::creating(function ($model): void {
            $model->uuid = (string) Str::uuid();

            if (auth()->check()) {
                $model->created_by = auth()->id();
            }
        });

        static::updating(function ($model): void {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });

        static::deleting(function ($model): void {
            if (auth()->check()) {
                $model->deleted_by = auth()->id();
                $model->save();
            }
        });
    }

    /**
     * Get the user that owns the photo.
     *
     * @return BelongsTo<User, UserPhoto>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the photo's computed public URL (supports S3 presigned).
     *
     * @return string
     */
    public function getUrlAttribute(): string
    {
        $path = $this->presigned_url
            ?: rtrim((string) ($this->path ?? ''), '/')
                . '/'
                . ltrim((string) ($this->name ?? ''), '/');

        if (!$path || str_ends_with((string)$path, '/') || !str_contains(basename((string)$path), '.')) {
            return asset('assets/images/default-avatar.jpg');
        }

        return str_starts_with((string)$path, 'http') || str_starts_with((string)$path, '/storage')
            ? (string)$path
            : asset('storage/' . $path);
    }
}
