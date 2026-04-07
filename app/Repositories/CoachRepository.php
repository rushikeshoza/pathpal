<?php

namespace App\Repositories;

use App\Models\Coach;
use Illuminate\Database\Eloquent\Collection;

class CoachRepository extends BaseRepository
{
    public function __construct(Coach $model)
    {
        $this->model = $model;
    }

    /**
     * Resolve coach primary key id by its UUID.
     *
     * @param string $uuid Coach UUID.
     *
     * @return int|null Coach id if found, otherwise null.
     */
    public function findIdByUuid(string $uuid): ?int
    {
        $coachId = $this->query(['id'])
            ->where('uuid', $uuid)
            ->value('id');

        if ($coachId === null) {
            return null;
        }

        return (int) $coachId;
    }

    public function getWorkshopOptions(): Collection
    {
        return $this->query(['id', 'coach_name', 'bio'], ['specialities:id,name'])
            ->orderBy('coach_name')
            ->get();
    }
}
