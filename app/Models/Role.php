<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class Role
 *
 * Model representing a role.
 *
 * @package App\Models
 */
class Role extends BaseModel
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'roles';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string> The mass assignable attributes.
     */
    protected $fillable = ['name'];

    /**
     * Define a many-to-many relationship with the Permission model.
     *
     * @return BelongsToMany The permissions relationship.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    /**
     * Define a many-to-many relationship with the AdminUser model.
     *
     * @return BelongsToMany The adminUsers relationship.
     */
    public function adminUsers(): BelongsToMany
    {
        return $this->belongsToMany(AdminUser::class);
    }
}
