<?php declare(strict_types=1);

namespace App\Services\Transaction;

use App\Contracts\ITransactionRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TransactionService
{
    /**
     * @var ITransactionRepository
     */
    private ITransactionRepository $transactionRepository;

    /**
     * @param ITransactionRepository $transactionRepository
     */
    public function __construct(ITransactionRepository $transactionRepository)
    {
        $this->transactionRepository = $transactionRepository;
    }

    /**
     * Get a paginated list of transactions.
     *
     * @param  array  $data
     * @return LengthAwarePaginator
     */
    public function getPaginatedList(array $data): LengthAwarePaginator
    {
        $perPage = (int) ($data['per_page'] ?? 10);
        $sortBy = $data['sort_by'] ?? 'created_at';
        $sortDir = $data['sort_dir'] ?? 'desc';

        return $this->transactionRepository->getPaginatedTransactions(
            $data,
            $perPage,
            $sortBy,
            $sortDir
        );
    }

    /**
     * Export transactions to CSV.
     *
     * @param  array  $filters
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response
     */
    public function exportTransactions(
        array $filters
    ): \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response {
        $fileName = 'transactions_' . now()->format('Y-m-d_H-i-s') . '.csv';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\TransactionExport($this->transactionRepository, $filters),
            $fileName,
            \Maatwebsite\Excel\Excel::CSV
        );
    }
}
