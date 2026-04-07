<?php declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class WorkplaceService
 *
 * Workplace-specific service entry used in the "My Services" dropdown.
 */
class WorkplaceService extends BaseModel
{
    use SoftDeletes;

    /**
     * @var string
     */
    protected $connection = 'pgsql';

    /**
     * @var string
     */
    protected $table = 'workplace_services';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'workplace_id',
        'title',
        'service_type',
        'service_url',
        'content_body',
        'csv_path',
        'created_by',
        'updated_by',
    ];

    /**
     * @return BelongsTo
     */
    public function workplace(): BelongsTo
    {
        return $this->belongsTo(Workplace::class);
    }
}

