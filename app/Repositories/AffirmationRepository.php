<?php declare(strict_types=1);

// app/Repositories/AffirmationRepository.php

namespace App\Repositories;

use App\Enums\AffirmationCanonicalType;
use App\Models\Affirmation;
use Illuminate\Database\Eloquent\Collection;

/**
 * Persistence for affirmations.
 */
class AffirmationRepository extends BaseRepository
{
    /**
     * @param Affirmation $model
     */
    public function __construct(Affirmation $model)
    {
        $this->model = $model;
    }

    /**
     * Resolve affirmation primary key by UUID.
     *
     * @param string $uuid
     *
     * @return int|null
     */
    public function findIdByUuid(string $uuid): ?int
    {
        $id = $this->query(['id'])
            ->where('uuid', $uuid)
            ->value('id');

        return $id !== null ? (int) $id : null;
    }

    /**
     * @param string $type Database value MORNING or EVENING.
     */
    public function findByType(string $type): ?Affirmation
    {
        /** @var Affirmation|null */
        return $this->model->newQuery()->where('type', $type)->first();
    }

    /**
     * Seeded pair, stable order (morning first).
     *
     * @return Collection<int, Affirmation>
     */
    public function getSeededPairOrdered(): Collection
    {
        $morningDb = AffirmationCanonicalType::Morning->toDatabaseType();
        $eveningDb = AffirmationCanonicalType::Evening->toDatabaseType();

        return $this->model->newQuery()
            ->whereIn('type', [$morningDb, $eveningDb])
            ->orderByRaw('CASE type WHEN ? THEN 0 WHEN ? THEN 1 ELSE 2 END', [$morningDb, $eveningDb])
            ->get();
    }
}

