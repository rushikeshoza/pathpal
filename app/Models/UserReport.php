<?php declare(strict_types=1);

// app/Models/UserReport.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Represents a user report submitted to support.
 *
 * @property int    $id
 * @property string $uuid
 * @property int    $reporter_user_id
 * @property int    $reported_user_id
 * @property string $status
 * @property string|null $comments
 */
class UserReport extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_reports';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'reporter_user_id',
        'reported_user_id',
        'status',
        'comments',
    ];

    /**
     * Get the user who submitted the report.
     *
     * @return BelongsTo<User, UserReport>
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_user_id');
    }

    /**
     * Get the user who was reported.
     *
     * @return BelongsTo<User, UserReport>
     */
    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }
}
