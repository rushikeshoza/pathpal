<?php declare(strict_types=1);
// app/Repositories/Traits/HasWorkshopFilters.php

namespace App\Repositories\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait HasWorkshopFilters
 *
 * Provides filtering logic for the WorkshopRepository.
 */
trait HasWorkshopFilters
{
    /**
     * Apply search filter to the query.
     *
     * @param Builder $query
     * @param string|null $search
     * @return Builder
     */
    protected function applySearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) {
            return $query;
        }

        $term = '%' . $search . '%';

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'ILIKE', $term)
                ->orWhereHas('coach', function ($sq) use ($term) {
                    $sq->where('coach_name', 'ILIKE', $term);
                });
        });
    }

    /**
     * Apply category filter to the query.
     *
     * @param Builder $query
     * @param int|null $categoryId
     * @return Builder
     */
    protected function applyCategoryFilter(Builder $query, ?int $categoryId): Builder
    {
        if (empty($categoryId)) {
            return $query;
        }

        return $query->where(function ($q) use ($categoryId) {
            $q->where('category_id', '=', $categoryId);
        });
    }

    /**
     * Apply coach filter to the query.
     *
     * @param Builder $query
     * @param int|null $coachId
     * @return Builder
     */
    protected function applyCoachFilter(Builder $query, ?int $coachId): Builder
    {
        if (empty($coachId)) {
            return $query;
        }

        return $query->where(function ($q) use ($coachId) {
            $q->where('coach_id', '=', $coachId);
        });
    }
}
