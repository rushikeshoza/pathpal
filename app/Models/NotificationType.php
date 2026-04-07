<?php declare(strict_types=1);
// app/Models/NotificationType.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class NotificationType
 *
 * Model for notification types (e.g., workshop_alert).
 *
 * @package App\Models
 * @property int $id
 * @property string $uuid
 * @property string $code
 * @property string $template
 */
class NotificationType extends BaseModel
{
    /**
     * @var bool
     */
    public $timestamps = false;
    /**
     * @var list<string>
     */
    protected $fillable = ['uuid', 'code', 'template'];

    /**
     * Get notifications of this type.
     *
     * @return HasMany<Notification, NotificationType>
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
