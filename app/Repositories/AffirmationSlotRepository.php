<?php declare(strict_types=1);

// app/Repositories/AffirmationSlotRepository.php

namespace App\Repositories;

use App\Models\AffirmationSlot;

/**
 * Persistence for affirmation_slots.
 */
class AffirmationSlotRepository extends BaseRepository
{
    /**
     * @param AffirmationSlot $model
     */
    public function __construct(AffirmationSlot $model)
    {
        $this->model = $model;
    }

    /**
     * @param string $uuid
     */
    public function findByUuidLoose(string $uuid): ?AffirmationSlot
    {
        /** @var AffirmationSlot|null */
        return $this->model->newQuery()->where('uuid', $uuid)->first();
    }

    /**
     * @param string $uuid
     */
    public function deleteByUuidLoose(string $uuid): bool
    {
        $row = $this->findByUuidLoose($uuid);
        if ($row === null) {
            return false;
        }

        return (bool) $row->delete();
    }

    /**
     * Remove all slots for an affirmation (bulk replace before regeneration).
     *
     * @param int $affirmationId
     *
     * @return int Rows deleted
     */
    public function deleteByAffirmationId(int $affirmationId): int
    {
        return $this->model->newQuery()->where('affirmation_id', $affirmationId)->delete();
    }

    /**
     * Hard-delete rows by primary key (used when post-commit external hydration fails).
     *
     * @param list<int> $ids
     */
    public function deleteByIds(array $ids): int
    {
        if ($ids === []) {
            return 0;
        }

        return $this->model->newQuery()->whereIn('id', $ids)->delete();
    }
}
