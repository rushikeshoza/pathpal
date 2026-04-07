<?php declare(strict_types=1);

// app/Http/Controllers/Admin/BlockedUserController.php

namespace App\Http\Controllers\Admin;

use App\Contracts\IAdminUserBlockService;
use App\DataTables\UserBlockDataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

final class BlockedUserController extends AdminBaseController
{
    public function __construct(
        private readonly UserBlockDataTable $dataTable,
        private readonly IAdminUserBlockService $service,
    ) {
    }

    public function index(): mixed
    {
        return $this->dataTable->render('admin.blocked-user.index');
    }

    public function view(string $blockUuid): View|RedirectResponse
    {
        $block = $this->service->findBlockByUuid($blockUuid);
        if (! $block) {
            return Redirect::route('admin.blocked-users.index')
                ->with('error', trans('common.record_not_found'));
        }

        return view('admin.blocked-user.view', compact('block'));
    }
}

