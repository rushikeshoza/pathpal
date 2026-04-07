<?php declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class WorkplaceEmployee
 *
 * Model representing a workplace employee (imported list).
 *
 * @package App\Models
 */
class WorkplaceEmployee extends BaseModel
{
    use SoftDeletes;

    /**
     * The connection name for the model.
     *
     * @var string
     */
    protected $connection = 'pgsql';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'workplace_employees';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'workplace_id',
        'user_id',
        'email',
    ];

    /**
     * Get the workplace associated with the employee.
     *
     * @return BelongsTo
     */
    public function workplace(): BelongsTo
    {
        return $this->belongsTo(Workplace::class);
    }

    /**
     * Get the user associated with the employee row (if mapped).
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * User matched by the same email (signup detection; independent of user_id).
     *
     * @return HasOne
     */
    public function userByEmail(): HasOne
    {
        return $this->hasOne(User::class, 'email', 'email');
    }
}
