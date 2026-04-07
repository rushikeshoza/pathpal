<?php

namespace App\Repositories;

use App\Models\Cms;

/**
 * Class CmsRepository
 *
 * Repository class for interacting with the `CMS` model.
 *
 * @package App\Repositories
 */
class CmsRepository extends BaseRepository
{
    /**
     * CmsRepository constructor.
     *
     * @param Cms $model The underlying model for the repository.
     */
    public function __construct(Cms $model)
    {
        $this->model = $model;
    }
}
