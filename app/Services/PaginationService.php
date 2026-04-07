<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class PaginationService
{
    /**
     * Paginate the given query or collection for infinite scroll.
     *
     * @param Builder|\Illuminate\Database\Query\Builder|Collection $query
     * @param int $perPage
     * @return array
     */
    public function paginate($query, int $perPage = 10): array
    {
        $data = $query instanceof Collection
            ? $this->paginateCollection($query, $perPage)
            : $query->paginate($perPage);

        return [
            'data' => $data->items(),
            'pagination' => [
                'current_page' => $data->currentPage(),
                'next_page' => $data->hasMorePages() ? $data->currentPage() + 1 : null,
                'has_more' => $data->hasMorePages(),
                'total' => $data->total(),
                'per_page' => $data->perPage(),
            ],
        ];
    }

    public function paginateCollection(Collection $items, int $perPage = 10, ?int $page = null): LengthAwarePaginator
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $results = $items->forPage($page, $perPage)->values();

        return new LengthAwarePaginator(
            $results,
            $items->count(),
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]
        );
    }
}
