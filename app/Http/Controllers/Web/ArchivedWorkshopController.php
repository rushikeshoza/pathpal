<?php declare(strict_types=1);
// app/Http/Controllers/Web/ArchivedWorkshopController.php

namespace App\Http\Controllers\Web;

use App\Contracts\Frontend\IWorkshopService;
use App\Http\Controllers\Web\FrontendBaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

/**
 * Class ArchivedWorkshopController
 *
 * Handles archived workshop listings.
 *
 * @package App\Http\Controllers\Web
 */
class ArchivedWorkshopController extends FrontendBaseController
{
    /**
     * @var IWorkshopService
     */
    private IWorkshopService $workshopService;

    /**
     * ArchivedWorkshopController constructor.
     *
     * @param  IWorkshopService  $workshopService
     */
    public function __construct(IWorkshopService $workshopService)
    {
        $this->workshopService = $workshopService;
    }

    /**
     * Show the archived workshops listing page.
     *
     * @return View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        try {
            $filters = $this->workshopService->getListingFilters();

            $workshop = null;
            $showReview = request()->query('show_review') === '1';

            if ($showReview && request()->filled('workshop_uuid')) {
                $workshop = $this->workshopService->getWorkshopByUuid((int)Auth::id(), (string)request()->query('workshop_uuid'));
            }

            return view($this->frontendViewPrefix . 'workshop.archived', [
                'categories' => $filters['categories'],
                'coaches'    => $filters['coaches'],
                'workshop'   => $workshop,
                'showReview' => $showReview,
            ]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'workshops.index');
        }
    }

    /**
     * Get paginated archived workshops (JSON) with optional search/filter.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        try {
            $userId  = (int)Auth::id();
            $page    = (int)$request->input('page', 1);
            $filters = [
                'search'      => $request->input('search', ''),
                'category_id' => $request->filled('category_id') ? (int) $request->input('category_id') : null,
                'coach_id'    => $request->filled('coach_id') ? (int) $request->input('coach_id') : null,
            ];

            if ($request->has('expand_category_id')) {
                // Deprecated branch (frontend no longer uses this)
                return $this->sendResponse(['success' => true, 'data' => ['html' => '', 'pagination' => ['has_more' => false]]]);
            }

            $perPage = (int)$request->input('perPage', 3);
            $result = $this->workshopService->getArchivedWorkshopsGroupedByCategoryPaginator($userId, $page, $perPage, $filters);

            $groups = $result['data']['groups'] ?? [];
            $pagination = $result['data']['pagination'] ?? ['has_more' => false];
            $html = '';

            // If we are infinite-scrolling specifically inside a single category page (page > 1)
            if (!empty($filters['category_id']) && $page > 1 && !empty($groups[0])) {
                $group = $groups[0];
                $html = view('frontend.workshop.partials.archived_workshop_cards', [
                    'items' => $group['items'],
                    'show_book_more' => !$group['has_more'],
                    'category_id' => $group['category']->id
                ])->render();
            } else {
                // Otherwise (Page 1 of dedicated category OR any page of main listing)
                $html = view('frontend.workshop.partials.archived_category_section', ['groups' => $groups])->render();
            }

            return $this->sendResponse([
                'success' => true,
                'message' => 'Archived workshops retrieved successfully.',
                'data' => [
                    'html' => $html,
                    'pagination' => $pagination,
                ]
            ]);
        } catch (Throwable $th) {
            Log::error('ArchivedWorkshopController::list error: ' . $th->getMessage(), [
                'trace' => $th->getTraceAsString(),
            ]);
            return $this->sendResponse([
                'success' => false,
                'message' => __('workshop.messages.load_error'),
            ], 200, 500);
        }
    }
}
