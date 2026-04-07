<?php declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Workplace
 *
 * Model representing a workplace.
 *
 * @package App\Models
 */
class Workplace extends BaseModel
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
    protected $table = 'workplaces';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'name',
        'address',
        'subscription_plan',
        'subscription_start',
        'subscription_end',
        'status',
        'created_by',
    ];

    /**
     * Get the users associated with the workplace.
     *
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the employees associated with the workplace.
     *
     * @return HasMany
     */
    public function employees(): HasMany
    {
        return $this->hasMany(WorkplaceEmployee::class);
    }

    /**
     * Get the services associated with the workplace.
     *
     * @return HasMany
     */
    public function services(): HasMany
    {
        return $this->hasMany(WorkplaceService::class);
    }
}
