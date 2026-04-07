<?php

namespace App\Http\Controllers\Admin;

use Throwable;
use Illuminate\Http\Request;
use App\Services\RoleService;
use Illuminate\Http\Response;
use App\Services\EnquiryService;
use Illuminate\Http\JsonResponse;
use App\DataTables\EnquiryDataTable;
use App\Http\Requests\Common\ChangeStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;

class EnquiryController extends AdminBaseController
{
    /**
     * @var EnquiryService The service for handling enquiry related operations.
     */
    protected $enquiryService;

    /**
     * @var RoleService The service for handling roles related operations.
     */
    protected $roleService;

    /**
     * @var EnquiryDataTable The DataTable instance for rendering the enquiry table.
     */
    protected $enquiryDataTable;

    /**
     * EnquiryController constructor.
     *
     * @param EnquiryService      $enquiryService      The service for handling enquiry related operations.
     * @param RoleService         $roleService         The service for handling roles related operations.
     * @param EnquiryDataTable    $enquiryDataTable    The DataTable instance for rendering the enquiry table.
     */
    public function __construct(
        RoleService $roleService,
        EnquiryService $enquiryService,
        EnquiryDataTable $enquiryDataTable,
    ) {
        $this->roleService = $roleService;
        $this->enquiryService = $enquiryService;
        $this->enquiryDataTable = $enquiryDataTable;
        $this->moduleName = trans("enquiry.module_name");
    }

    /**
     * Display a list of enquiries
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return $this->enquiryDataTable->render($this->adminViewPrefix . "enquiry.index");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Remove the specified enquiry from storage.
     *
     * @param Request $request     The request object.
     * @param string  $enquiryUuid The UUID of the enquiry to delete.
     * @return JsonResponse
     */
    public function delete(Request $request, string $enquiryUuid): JsonResponse
    {
        $response = null;
        if ($request->ajax()) {
            FacadesDB::beginTransaction();
            try {
                $this->enquiryService->deleteEnquiry($enquiryUuid);

                FacadesDB::commit();

                $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

                app('logging')->logInfo(msg: $msg, uuid: $enquiryUuid);

                $response = FacadesResponse::json(
                    $msg,
                    Response::HTTP_NO_CONTENT
                );
            } catch (Throwable $th) {
                FacadesDB::rollBack();
                app('logging')->logErr($th);
                $response = FacadesResponse::json($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        }
        return $response;
    }

    /**
     * Display the specified enquiry.
     *
     * @param string $enquiryUuid The UUID of the enquiry to view.
     * @return View|RedirectResponse
     */
    public function view(string $enquiryUuid): View|RedirectResponse
    {
        try {
            $enquiry = $this->enquiryService->findByEnquiryUuid($enquiryUuid);
            return view($this->adminViewPrefix . "enquiry.view", compact("enquiry"));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "enquiry.index");
        }
    }

    /**
     * Change the status of the enquiry
     *
     * @param string $enquiryUuid The UUID of the enquiry to view.
     * @return JsonResponse
     */
    public function changeStatus(ChangeStatus $request, string $enquiryUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->enquiryService->updateEnquiry($enquiryUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $enquiryUuid, data: $data);

            return FacadesResponse::json(
                $msg,
                Response::HTTP_NO_CONTENT
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            app('logging')->logErr($th);
            return FacadesResponse::json($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
