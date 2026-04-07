<?php declare(strict_types=1);

// app/DataTables/TransactionDataTable.php

namespace App\DataTables;

use App\Contracts\ITransactionRepository;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TransactionDataTable extends DataTable
{
    /**
     * @param ITransactionRepository $transactionRepository
     */
    public function __construct(
        private readonly ITransactionRepository $transactionRepository,
    ) {
    }

    /**
     * @param QueryBuilder<Transaction> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->addColumn('user', function (Transaction $transaction): string {
                if ($transaction->user) {
                    $firstName = $transaction->user->first_name ?? '';
                    $lastName = $transaction->user->last_name ?? '';
                    $fullName = trim($firstName . ' ' . $lastName);
                    return $fullName ?: 'N/A';
                }
                return 'N/A';
            })
            ->addColumn('plan_workshop', function (Transaction $transaction): string {
                if ($transaction->payment_type->value === 'SUBSCRIPTION') {
                    return $transaction->subscription?->subscriptionPlan?->name ?? 'N/A';
                }
                return $transaction->workshopBooking?->workshop?->title ?? 'N/A';
            })
            ->editColumn('payment_type', function (Transaction $transaction): string {
                return $transaction->payment_type->value ?? 'N/A';
            })
            ->editColumn('amount', function (Transaction $transaction): string {
                return $transaction->currency . ' ' . number_format((float) $transaction->amount, 2);
            })
            ->editColumn('status', function (Transaction $transaction): string {
                if ($transaction->status->value === 'COMPLETED') {
                    $statusColor = 'success';
                } elseif ($transaction->status->value === 'FAILED') {
                    $statusColor = 'danger';
                } else {
                    $statusColor = 'warning';
                }
                $statusValue = $transaction->status->value ?? 'N/A';
                
                return '<span class="badge bg-' . $statusColor . '">' . $statusValue . '</span>';
            })
            ->editColumn('created_at', function (Transaction $transaction): string {
                return $transaction->created_at?->format('Y-m-d') ?? 'N/A';
            })
            ->rawColumns(['status'])
            ->filterColumn('user', function ($query, $keyword) {
                 $query->whereHas('user', function ($q) use ($keyword) {
                     $q->where(function ($subQ) use ($keyword) {
                         $subQ->where('first_name', 'ilike', "%{$keyword}%")
                              ->orWhere('last_name', 'ilike', "%{$keyword}%");
                     });
                 });
            })
            ->filterColumn('plan_workshop', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->whereHas('subscription.subscriptionPlan', function ($subQ) use ($keyword) {
                         $subQ->where('name', 'ilike', "%{$keyword}%");
                    })
                    ->orWhereHas('workshopBooking.workshop', function ($workQ) use ($keyword) {
                         $workQ->where('title', 'ilike', "%{$keyword}%");
                    });
                });
            });
    }

    /**
     * @return QueryBuilder<Transaction>
     */
    public function query(): QueryBuilder
    {
        return $this->transactionRepository->getAdminDatatableQuery($this->request()->all());
    }

    /**
     * HTML builder for the transactions table.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('transactions-table')
            ->columns($this->getColumns())
            ->responsive(true)
            ->parameters(['responsive' => true])
            ->dom('lfrtip')
            ->minifiedAjax('', '
                data.user_id = $("#filter-user").val();
                data.plan_type = $("#filter-plan").val();
                data.status = $("#filter-status").val();
                data.transaction_type = $("#filter-type").val();
                data.date_from = $("#filter-date-from").val();
                data.date_to = $("#filter-date-to").val();
            ')
            ->orderBy(5, 'desc');
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('user')->title('User')->searchable(true)->name('user'),
            Column::make('plan_workshop')
                ->title('Plan/Workshop')
                ->searchable(true)
                ->name('plan_workshop')
                ->orderable(false),
            Column::make('payment_type')->title('Transaction Type')->searchable(true),
            Column::make('amount')->title('Amount')->searchable(true),
            Column::make('status')->title('Status')->searchable(true),
            Column::make('created_at')->title('Date')->searchable(false),
        ];
    }
}
