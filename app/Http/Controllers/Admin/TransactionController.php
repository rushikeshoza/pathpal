<?php declare(strict_types=1);

// app/Http/Controllers/Admin/TransactionController.php
namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TransactionListRequest;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\Transaction\TransactionService;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TransactionController extends Controller
{
    /**
     * @var TransactionService
     */
    private TransactionService $transactionService;

    /**
     * @param TransactionService $transactionService
     */
    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    /**
     * Display a listing of the transactions.
     *
     * @param  \App\DataTables\TransactionDataTable  $dataTable
     * @return mixed
     */
    public function index(\App\DataTables\TransactionDataTable $dataTable): mixed
    {
        $users = User::orderBy('first_name')->get(['id', 'first_name', 'last_name']);
        $plans = SubscriptionPlan::whereIn(
            'name',
            ['PATHPAL EVERGREEN', 'WHITE GLOVE', 'WORKPLACE']
        )->get(['id', 'name', 'slug']);
        $statuses = PaymentStatusEnum::cases();
        $paymentTypes = PaymentTypeEnum::cases();

        return $dataTable->render(
            'admin.subscription.transactions.index',
            compact('users', 'plans', 'statuses', 'paymentTypes')
        );
    }

    /**
     * Export transactions to CSV.
     *
     * @param  TransactionListRequest  $request
     * @return BinaryFileResponse|Response
     */
    public function export(TransactionListRequest $request): BinaryFileResponse|Response
    {
        return $this->transactionService->exportTransactions($request->all());
    }
}
