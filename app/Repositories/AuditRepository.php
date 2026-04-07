<?php

namespace App\Repositories;

use OwenIt\Auditing\Models\Audit;

/**
 * Class AuditRepository
 *
 * Repository class for interacting with the `Audit` model.
 *
 * @package App\Repositories
 */
class AuditRepository extends BaseRepository
{
    /**
     * AuditRepository constructor.
     *
     * @param Audit $model The underlying model for the repository.
     */
    public function __construct(Audit $model)
    {
        $this->model = $model;
    }
}
