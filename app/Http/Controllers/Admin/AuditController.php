<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\AuditDataTable;
use Illuminate\View\View;

class AuditController extends AdminBaseController
{
    /**
     * @var AuditDataTable The DataTable instance for rendering the Audit table.
     */
    protected $auditDataTable;

    /**
     * AuditController constructor
     *
     * @param AuditDataTable $auditDataTable the DataTable instance for rendering the Audit table.
     */
    public function __construct(AuditDataTable $auditDataTable)
    {
        $this->auditDataTable = $auditDataTable;
        $this->moduleName = trans("audit.module_name");
    }

    /**
     * Display a listing of the audits.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return $this->auditDataTable->render($this->adminViewPrefix . "audit.index");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }
}
