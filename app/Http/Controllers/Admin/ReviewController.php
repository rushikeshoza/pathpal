<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ReviewDataTable;
use App\Http\Requests\Common\ChangeStatus;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Http\Response;
use Throwable;

/**
 * Class ReviewController
 *
 * Controller for managing review functionality.
 */
class ReviewController extends AdminBaseController
{
    /**
     * @var ReviewService The service for handling review-related operations.
     */
    protected $reviewService;

    /**
     * @var ReviewDataTable The DataTable instance for rendering the review table.
     */
    protected $reviewDataTable;


    /**
     * ReviewController constructor.
     *
     * @param ReviewService        $reviewService    The service for handling review-related operations.
     * @param ReviewDataTable      $reviewDataTable  The DataTable instance for rendering the review table.
     */
    public function __construct(
        ReviewService $reviewService,
        ReviewDataTable $reviewDataTable
    ) {
        $this->reviewService = $reviewService;
        $this->reviewDataTable = $reviewDataTable;
        $this->moduleName = trans('review.module_name');
    }

    /**
     * Display a listing of reviews.
     *
     * @return View|RedirectResponse
     */
    public function index(): mixed
    {
        try {
            return $this->reviewDataTable->render($this->adminViewPrefix . 'reviews.index');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }
    /**
     * Display the specified review.
     *
     * @param string $reviewUuid The UUID of the review to view.
     *
     * @return View|RedirectResponse
     */
    public function view(string $reviewUuid): mixed
    {
        try {
            $review = $this->reviewService->findByReviewUuid($reviewUuid);
            return view($this->adminViewPrefix . 'reviews.view', compact('review'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "reviews.index");
        }
    }
    /**
     * Change the status of the review
     *
     * @param string $reviewUuid The UUID of the review to view.
     */
    public function changeStatus(ChangeStatus $request, string $reviewUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->reviewService->updateReview($reviewUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $reviewUuid, data: $data);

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
