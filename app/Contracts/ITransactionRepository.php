<?php declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ITransactionRepository
{
    /**
     * Get paginated transactions.
     *
     * @param  array  $filters
     * @param  int  $perPage
     * @param  string  $sortBy
     * @param  string  $sortDirection
     * @return LengthAwarePaginator
     */
    public function getPaginatedTransactions(
        array $filters,
        int $perPage = 10,
        string $sortBy = 'created_at',
        string $sortDirection = 'desc'
    ): LengthAwarePaginator;

    /**
     * Get query builder for admin datatable list.
     *
     * @param  array  $filters
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function getAdminDatatableQuery(array $filters = []): \Illuminate\Database\Eloquent\Builder;
}
