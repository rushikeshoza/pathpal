<?php declare(strict_types=1);
// app/Http/Controllers/Web/WorkshopController.php

namespace App\Http\Controllers\Web;

use App\DTO\Frontend\WorkshopSearchCriteriaDTO;
use App\Enums\DatabaseWorkshopBookingStatusEnum;
use App\Helpers\CalendarHelper;
use App\Http\Controllers\Web\FrontendBaseController;
use App\Contracts\Frontend\IWorkshopService;
use App\Services\Workshop\WorkshopReviewService;
use App\Http\Requests\Workshop\WorkshopReviewRequest;
use App\Exceptions\WorkshopException;
use App\Models\Workshop;
use App\Models\User;
use App\Repositories\Frontend\UserSubscriptionRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Throwable;
use Carbon\Carbon;

/**
 * Class WorkshopController
 *
 * Handles workshop listing and interaction.
 *
 * @package App\Http\Controllers\Web
 */
class WorkshopController extends FrontendBaseController
{
    /**
     * @var IWorkshopService
     */
    private IWorkshopService $workshopService;

    /**
     * @var \App\Contracts\IWorkshopBookingService
     */
    private \App\Contracts\IWorkshopBookingService $bookingService;

    /**
     * @var WorkshopReviewService
     */
    private WorkshopReviewService $workshopReviewService;

    /**
     * WorkshopController constructor.
     *
     * @param  IWorkshopService  $workshopService
     * @param  \App\Contracts\IWorkshopBookingService $bookingService
     * @param  WorkshopReviewService $workshopReviewService
     */
    public function __construct(
        IWorkshopService $workshopService,
        \App\Contracts\IWorkshopBookingService $bookingService,
        WorkshopReviewService $workshopReviewService
    ) {
        $this->workshopService = $workshopService;
        $this->bookingService = $bookingService;
        $this->workshopReviewService = $workshopReviewService;
    }


    /**
     * Submit a workshop review.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Submit a workshop review.
     * @param  \App\Http\Requests\Workshop\WorkshopReviewRequest  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function submitReview(WorkshopReviewRequest $request)
    {
        $data = array_merge($request->validated(), [
            'user_id' => (int)Auth::id(),
        ]);

        $targetUrl = $request->input('redirect_to') ?: null;

        try {
            $this->workshopReviewService->submitReview($data);

            $message = $request->input('source_screen') === 'meeting'
                ? __('workshop.messages.review_success')
                : __('workshop.messages.review_submitted_generic');

            return $this->redirectClean($message, 'success', ['show_review', 'workshop_uuid'], $targetUrl);
        } catch (WorkshopException $e) {
            return $this->redirectClean($e->getMessage(), 'error', ['show_review', 'workshop_uuid'], $targetUrl);
        } catch (Throwable $th) {
            Log::error('WorkshopController submitReview error: ' . $th->getMessage());
            return $this->redirectClean(__('workshop.messages.review_failed'), 'error', ['show_review', 'workshop_uuid'], $targetUrl);
        }
    }

    /**
     * Cancel review from meeting screen.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function cancelReview(Request $request): RedirectResponse
    {
        $targetUrl = $request->input('redirect_to') ?: route('frontend.workshops.index');
        $message   = __('workshop.messages.review_success');

        return $this->redirectClean($message, 'success', ['show_review', 'workshop_uuid'], $targetUrl);
    }

    /**
     * Book a free workshop using available credits.
     *
     * @param  string  $uuid
     * @return RedirectResponse|JsonResponse
     */
    public function bookFree(string $uuid): RedirectResponse
    {
        try {
            $userId = (int)auth()->id();
            $workshop = $this->workshopService->getWorkshopByUuid($userId, $uuid);

            if (!$workshop) {
                $response = redirect()->back()->with('error', __('workshop.messages.not_found'));
            } elseif (!app(UserSubscriptionRepository::class)->hasAvailableCredits($userId)) {
                // REDIRECT TO STRIPE IF NO CREDITS:
                // If the user called book-free but has no credits (stale UI or direct POST),
                // redirect them to the Stripe checkout flow instead of just erroring.
                $response = redirect()->route('frontend.stripe.checkout.workshop', $uuid, 307);
            } else {
                $this->bookingService->bookFreeWorkshop($userId, (int)$workshop['id']);
                $response = redirect()->back()->with([
                    'success' => __('workshop.messages.booking_success'),
                    'auto_dismiss' => true
                ]);
            }
        } catch (\Exception $th) {
            $message = str_contains($th->getMessage(), 'No query results')
                ? __('workshop.messages.not_found')
                : $th->getMessage();
            $response = redirect()->back()->with(['error' => $message, 'auto_dismiss' => true]);
        } catch (Throwable $th) {
            Log::error('Unexpected checkout error: ' . $th->getMessage());
            $response = redirect()->back()->with([
              'error' => __('workshop.messages.booking_failed'),
              'auto_dismiss' => true
            ]);
        }

        return $response;
    }

    /**
     * Show the main workshop listing page (HTML).
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        try {
            $filters = $this->workshopService->getListingFilters();

            return view($this->frontendViewPrefix . 'workshop.index', [
                'categories' => $filters['categories'],
                'coaches' => $filters['coaches'],
                'hasArchivedWorkshops' => $this->workshopService->hasArchivedWorkshops((int)Auth::id()),
            ]);

        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'home');
        }
    }

    /**
     * Get paginated workshops grouped by date (JSON).
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        try {
            $criteria = WorkshopSearchCriteriaDTO::fromRequest((int)auth()->id(), $request);
            $result = $this->workshopService->getPaginatedListing($criteria);
            return $this->sendResponse($result);
        } catch (Throwable $th) {
            return $this->sendResponse([
                'success' => false,
                'message' => $th->getMessage(),
            ], 200, 500);
        }
    }

    /**
     * Get paginated workshops for a specific date (JSON).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function listByDate(Request $request): JsonResponse
    {
        try {
            $date = $request->input('date');
            if (!$date) {
                return $this->sendResponse(['success' => false, 'message' => 'Date is required'], 200, 400);
            }
            $criteria = WorkshopSearchCriteriaDTO::fromRequest((int)auth()->id(), $request);
            $result = $this->workshopService->getWorkshopsByDate($criteria, $date);
            return $this->sendResponse($result);
        } catch (Throwable $th) {
            return $this->sendResponse([
                'success' => false,
                'message' => $th->getMessage(),
            ], 200, 500);
        }
    }

    /**
     * Show workshops for a specific date (HTML).
     *
     * @param string $date
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function dateView(string $date)
    {
        try {
            $formattedDate = Carbon::parse($date)->format('l, M j');
            $filters = $this->workshopService->getListingFilters();

            return view($this->frontendViewPrefix . 'workshop.date-listing', [
                'date' => $date,
                'formattedDate' => $formattedDate,
                'categories' => $filters['categories'],
                'coaches' => $filters['coaches'],
                'hasArchivedWorkshops' => $this->workshopService->hasArchivedWorkshops((int)Auth::id()),
            ]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'workshops.index');
        }
    }

    /**
     * Show a single workshop detail page (HTML).
     *
     * @param string $uuid
     * @return View|RedirectResponse
     */
    public function detail(string $uuid): View|RedirectResponse
    {
        try {
            $search = request('search');
            if ($search !== null && $search !== '') {
                $response = redirect()->route(
                    $this->frontendRoutePrefix . 'workshops.index',
                    ['search' => $search]
                );
            } else {
                $workshop = $this->workshopService->getWorkshopByUuid((int) auth()->id(), $uuid);
                if (!$workshop) {
                    $response = redirect()
                        ->route($this->frontendRoutePrefix . 'workshops.index')
                        ->with(['error' => __('workshop.messages.not_found'), 'auto_dismiss' => true]);
                } else {
                    $showReview = false;
                    $hasSessionMessage = session()->has('success') || session()->has('error');

                    if (request()->query('show_review') == '1') {
                        if (!Auth::check()) {
                            return redirect()->guest(route('login'));
                        }

                        if (!$hasSessionMessage) {
                            $showReview = $this->bookingService->hasAttended((int)Auth::id(), (int)$workshop['id']);
                        }
                    }

                    $response = view($this->frontendViewPrefix . 'workshop.details', [
                        'workshop' => $workshop,
                        'showReview' => $showReview,
                        'hasArchivedWorkshops' => $this->workshopService->hasArchivedWorkshops((int)Auth::id()),
                    ]);
                }
            }
            return $response;
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'workshops.index');
        }
    }

    /**
     * Download a workshop calendar invitation in .ics format.
     *
     * @param string $uuid
     * @return \Illuminate\Http\Response|RedirectResponse
     */
    public function icsDownload(string $uuid): Response|RedirectResponse
    {
        try {
            $workshop = $this->workshopService->getWorkshopByUuid(auth()->id() ? (int)auth()->id() : null, $uuid);
            if (!$workshop) {
                return redirect()->route($this->frontendRoutePrefix . 'workshops.index')
                    ->with(['error' => __('workshop.messages.not_found'), 'auto_dismiss' => true]);
            }

            $description = "Facilitator: " . ($workshop['coach']['coach_name'] ?? 'Coach');

            $icsContent = CalendarHelper::ics(
                $workshop['title'],
                $description,
                Carbon::parse($workshop['start_time']),
                Carbon::parse($workshop['end_time']),
                $workshop['timezone'] ?? null
            );

            return response($icsContent)
                ->header('Content-Type', 'text/calendar')
                ->header('Content-Disposition', 'attachment; filename="workshop-invite.ics"');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'workshops.index');
        }
    }
}
