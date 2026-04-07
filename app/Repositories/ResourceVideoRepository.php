<?php

namespace App\Repositories;

use App\Models\ResourceVideo;
use Illuminate\Support\Collection;

/**
 * Class ResourceVideoRepository
 *
 * Repository class for interacting with the `ResourceVideo` model.
 *
 * @package App\Repositories
 */
class ResourceVideoRepository extends BaseRepository
{
    /**
     * ResourceVideoRepository constructor.
     *
     * @param ResourceVideo $model The underlying model for the repository.
     */
    public function __construct(ResourceVideo $model)
    {
        $this->model = $model;
    }

    /**
     * Get active resource video options for dropdown.
     *
     * @return Collection
     */
    public function getActiveOptions(): Collection
    {
        return $this->query(['id', 'name'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }
}
