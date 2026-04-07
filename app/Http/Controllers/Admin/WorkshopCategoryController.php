<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\DataTables\WorkshopCategoryDataTable;
use App\Enums\WorkshopCategoryStatusEnum;
use App\Http\Requests\Workshop\WorkshopCategoryStoreRequest;
use App\Services\AdminWorkshopCategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;

class WorkshopCategoryController extends AdminBaseController
{
    /**
     * @param WorkshopCategoryDataTable $workshopCategoryDataTable Datatable instance.
     * @param AdminWorkshopCategoryService $adminWorkshopCategoryService Category service instance.
     */
    public function __construct(
        private readonly WorkshopCategoryDataTable $workshopCategoryDataTable,
        private readonly AdminWorkshopCategoryService $adminWorkshopCategoryService
    ) {
        $this->moduleName = trans('workshop.category.module_name');
    }

    /**
     * Display workshop categories page.
     */
    public function index(): View|RedirectResponse|JsonResponse
    {
        try {
            return $this->workshopCategoryDataTable->render('admin.workshop.category.index');
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, 'admin.workshops.index');
        }
    }

    /**
     * Show workshop category create form.
     */
    public function create(): View|RedirectResponse
    {
        try {
            return view('admin.workshop.category.create', ['statuses' => $this->categoryStatuses()]);
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, 'admin.workshops.categories.index');
        }
    }

    /**
     * Store a new workshop category.
     */
    public function store(WorkshopCategoryStoreRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->adminWorkshopCategoryService->createCategory($data);
            FacadesDB::commit();

            $msg = trans('common.create_successfully', ['module' => $this->moduleName]);
            app('logging')->logInfo(msg: $msg, data: $data);

            return redirect()->route('admin.workshops.categories.index')->with('success', $msg);
        } catch (\Throwable $th) {
            FacadesDB::rollBack();

            return $this->handleControllerError($th, 'admin.workshops.categories.index');
        }
    }

    /**
     * Delete a workshop category by ID.
     */
    public function delete(int $categoryId): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $result = $this->adminWorkshopCategoryService->deleteCategory($categoryId);
            if (! $result['ok']) {
                FacadesDB::rollBack();

                return $this->redirectToRouteWithError('admin.workshops.categories.index', $result['message']);
            }

            FacadesDB::commit();
            app('logging')->logInfo(msg: $result['message'], data: ['category_id' => $categoryId]);

            return redirect()->route('admin.workshops.categories.index')->with('success', $result['message']);
        } catch (\Throwable $th) {
            FacadesDB::rollBack();

            return $this->handleControllerError($th, 'admin.workshops.categories.index');
        }
    }

    /**
     * Get status dropdown options for category create form.
     *
     * @return array<string, string>
     */
    private function categoryStatuses(): array
    {
        return [
            WorkshopCategoryStatusEnum::ACTIVE->value => trans('workshop.category.status.active'),
            WorkshopCategoryStatusEnum::INACTIVE->value => trans('workshop.category.status.inactive'),
        ];
    }
}

