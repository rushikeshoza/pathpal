<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\SubscriptionDataTable;
use App\Http\Requests\Common\ChangeStatus;
use App\Http\Requests\Subscription\SubscriptionCreateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\Subscription\SubscriptionUpdateRequest;
use App\Services\SubscriptionService;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;
use Throwable;

/**
 * Class SubscriptionController
 *
 * Controller for managing Subscription functionality.
 */
class SubscriptionController extends AdminBaseController
{
    /**
     * @var SubscriptionService
     * The service for handling managing subscription related operations.
     */
    protected $subscriptionService;

    /**
     * @var SubscriptionDataTable
     * The DataTable instance for rendering the managing subscription table.
     */
    protected $subscriptionDataTable;


    /**
     * ManageSubscriptionController constructor.
     *
     * @param SubscriptionService  $subscriptionService
     * The service for handling managing subscription related operations.
     *
     * @param SubscriptionDataTable $subscriptionDataTable
     * The DataTable instance for rendering the user table.
     */
    public function __construct(
        SubscriptionService $subscriptionService,
        SubscriptionDataTable $subscriptionDataTable
    ) {
        $this->subscriptionService = $subscriptionService;
        $this->subscriptionDataTable = $subscriptionDataTable;
        $this->moduleName = trans('subscription.module_name');
    }

    /**
     * Display a listing of users.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return $this->subscriptionDataTable->render(
                $this->adminViewPrefix . 'subscription.index'
            );
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new Subscription.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            return view($this->adminViewPrefix . 'subscription.create');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "subscriptions.index");
        }
    }

    /**
     * Store a newly created Subscription in storage.
     *
     * @param SubscriptionCreateRequest $request
     * The request containing the validated data for creating a new ManageSubscription.
     *
     * @return RedirectResponse
     */
    public function store(SubscriptionCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->subscriptionService->createSubscription($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . 'subscriptions.index')->with(
                'success',
                $msg
            );
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "subscriptions.index");
        }
    }

    /**
     * Show the form for editing the specified ManageSubscription.
     *
     * @param string $subscriptionUuid The uuid of the user to edit.
     *
     * @return View|RedirectResponse
     */
    public function edit(string $subscriptionUuid): View|RedirectResponse
    {
        try {
            $subscription = $this->subscriptionService->findBySubscriptionUuid($subscriptionUuid);
            return view($this->adminViewPrefix . 'subscription.edit', compact('subscription'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "subscriptions.index");
        }
    }

    /**
     * Update the specified user in storage.
     *
     * @param string $subscriptionUuid The UUID of the user to update.
     * @param SubscriptionUpdateRequest $request The request containing the validated data for
     * updating the user.
     *
     * @return RedirectResponse
     */
    public function update(string $subscriptionUuid, SubscriptionUpdateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->subscriptionService->updateSubscription($subscriptionUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $subscriptionUuid, data: $data);

            return Redirect::route($this->adminRoutePrefix . 'subscriptions.index')->with(
                'success',
                $msg
            );
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "subscriptions.index");
        }
    }

    /**
     * Remove the specified user from storage.
     *
     * @param Request $request The request object.
     * @param string  $subscriptionUuid The UUID of the user to delete.
     *
     * @return JsonResponse
     */
    public function delete(Request $request, string $subscriptionUuid): JsonResponse
    {
        $response = null;

        if ($request->ajax()) {
            FacadesDB::beginTransaction();
            try {
                $this->subscriptionService->deleteSubscription($subscriptionUuid);

                FacadesDB::commit();

                $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

                app('logging')->logInfo(msg: $msg, uuid: $subscriptionUuid);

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
     * Display the specified subscription.
     *
     * @param string $subscriptionUuid The UUID of the user to view.
     *
     * @return View|RedirectResponse
     */
    public function view(string $subscriptionUuid): View|RedirectResponse
    {
        try {
            $subscription = $this->subscriptionService->findBySubscriptionUuid($subscriptionUuid);
            return view($this->adminViewPrefix . 'subscription.view', compact('subscription'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "subscriptions.index");
        }
    }

    /**
     * Change the status of the user
     *
     * @param string $subscriptionUuid The UUID of the user to view.
     * @return JsonResponse
     */
    public function changeStatus(ChangeStatus $request, string $subscriptionUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->subscriptionService->updateSubscription($subscriptionUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $subscriptionUuid, data: $data);

            return FacadesResponse::json(
                $msg,
                Response::HTTP_NO_CONTENT
            );
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            app('logging')->logErr($th);
            return FacadesResponse::json($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
