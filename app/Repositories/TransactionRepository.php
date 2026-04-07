<?php declare(strict_types=1);

// app/Repositories/TransactionRepository.php
namespace App\Repositories;

use App\Contracts\ITransactionRepository;
use App\Enums\PaymentTypeEnum;
use App\Models\Transaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class TransactionRepository extends BaseRepository implements ITransactionRepository
{
    /**
     * @param Transaction $model
     */
    public function __construct(Transaction $model)
    {
        parent::__construct($model);
    }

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
    ): LengthAwarePaginator {
        $query = $this->getAdminDatatableQuery($filters);

        return $query->orderBy($sortBy, $sortDirection)->paginate($perPage);
    }

    /**
     * Get query builder for admin datatable list.
     *
     * @param  array  $filters
     * @return Builder
     */
    public function getAdminDatatableQuery(array $filters = []): Builder
    {
        $query = $this->model->newQuery()
            ->with(['user', 'subscription.subscriptionPlan', 'workshopBooking.workshop']);

        // Base filter: Only subscriptons of PathPal Evergreen, White Glove and WORKPLACE, OR Workshop payments
        $query->where(function (Builder $q) {
            $q->where('payment_type', PaymentTypeEnum::WORKSHOP->value)
              ->orWhere(function (Builder $subQ) {
                  $subQ->where('payment_type', PaymentTypeEnum::SUBSCRIPTION->value)
                       ->whereHas('subscription.subscriptionPlan', function (Builder $planQ) {
                           $planQ->whereIn('name', ['PATHPAL EVERGREEN', 'WHITE GLOVE', 'WORKPLACE']);
                       });
              });
        });

        $this->applyFilters($query, $filters);

        return $query;
    }

    /**
     * @param  Builder  $query
     * @param  array  $filters
     * @return void
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['plan_type'])) {
            $query->whereHas('subscription.subscriptionPlan', function (Builder $q) use ($filters) {
                $q->where('slug', $filters['plan_type']);
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['transaction_type'])) {
            $query->where('payment_type', $filters['transaction_type']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
    }
}
