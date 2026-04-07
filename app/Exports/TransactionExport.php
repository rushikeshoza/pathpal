<?php declare(strict_types=1);

// app/Exports/TransactionExport.php
namespace App\Exports;

use App\Contracts\ITransactionRepository;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Database\Eloquent\Builder;

class TransactionExport implements FromQuery, WithHeadings, WithMapping
{
    /**
     * @param ITransactionRepository $transactionRepository
     * @param array $filters
     */
    public function __construct(
        private readonly ITransactionRepository $transactionRepository,
        private readonly array $filters = []
    ) {
    }

    /**
     * @return Builder
     */
    public function query(): Builder
    {
        return $this->transactionRepository->getAdminDatatableQuery($this->filters);
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Transaction ID',
            'User',
            'User Email',
            'Plan/Workshop',
            'Transaction Type',
            'Amount',
            'Currency',
            'Status',
            'Date',
            'Stripe Payment Intent ID',
            'Stripe Charge ID',
        ];
    }

    /**
     * @param Transaction $transaction
     * @return array
     */
    public function map($transaction): array
    {
        $userName = $transaction->user
            ? trim(($transaction->user->first_name ?? '') . ' ' . ($transaction->user->last_name ?? ''))
            : 'N/A';

        if ($transaction->payment_type->value === 'SUBSCRIPTION') {
            $planWorkshop = $transaction->subscription?->subscriptionPlan?->name ?? 'N/A';
        } else {
            $planWorkshop = $transaction->workshopBooking?->workshop?->title ?? 'N/A';
        }

        return [
            $transaction->uuid,
            $userName,
            $transaction->user->email ?? 'N/A',
            $planWorkshop,
            $transaction->payment_type->value ?? 'N/A',
            number_format((float) $transaction->amount, 2),
            $transaction->currency,
            $transaction->status->value ?? 'N/A',
            $transaction->created_at?->format('Y-m-d H:i:s') ?? 'N/A',
            $transaction->stripe_payment_intent_id ?? 'N/A',
            $transaction->stripe_charge_id ?? 'N/A',
        ];
    }
}
