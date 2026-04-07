<?php

namespace App\Repositories;

use App\Models\ResourceMedia;

/**
 * Class ResourceMediaRepository
 *
 * Repository class for interacting with the `ResourceMedia` model.
 *
 * @package App\Repositories
 */
class ResourceMediaRepository extends BaseRepository
{
    /**
     * ResourceMediaRepository constructor.
     *
     * @param ResourceMedia $model The underlying model for the repository.
     */
    public function __construct(ResourceMedia $model)
    {
        $this->model = $model;
    }
}
