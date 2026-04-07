<?php declare(strict_types=1);

// app/Http/Controllers/Admin/AffirmationSlotController.php

namespace App\Http\Controllers\Admin;

use App\DataTables\AffirmationSlotDataTable;
use App\Enums\AffirmationCanonicalType;
use App\Exceptions\AffirmationSlotGenerationException;
use App\Exceptions\ZoomServiceException;
use App\Http\Requests\AffirmationSlot\AffirmationSlotPreviewRequest;
use App\Http\Requests\AffirmationSlot\AffirmationSlotSaveGeneratedRequest;
use App\Models\Affirmation;
use App\Repositories\AffirmationRepository;
use App\Services\AffirmationSlotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Illuminate\View\View;

/**
 * Slots: list, view, delete; generate flow lives on dedicated routes (entry from Affirmations).
 */
class AffirmationSlotController extends AdminBaseController
{
    /**
     * @param AffirmationSlotService   $slotService
     * @param AffirmationSlotDataTable $dataTable
     * @param AffirmationRepository    $affirmationRepository
     */
    public function __construct(
        protected AffirmationSlotService $slotService,
        protected AffirmationSlotDataTable $dataTable,
        protected AffirmationRepository $affirmationRepository,
    ) {
        $this->moduleName = trans('affirmationSlot.module_name');
    }

    /**
     * Read-only slot detail for admin.
     *
     * @return View|RedirectResponse
     */
    public function show(string $slotUuid): View|RedirectResponse
    {
        try {
            $slot = $this->slotService->findSlotForAdminView($slotUuid);
            if ($slot === null) {
                return Redirect::route($this->adminRoutePrefix . 'affirmation-slots.index')
                    ->withErrors(['error' => trans('affirmationSlot.not_found')]);
            }

            $rawVideo = $slot->getAttributes()['video_url'] ?? null;
            $videoUrl = $this->slotService->getVideoPublicUrl(
                $rawVideo !== null && $rawVideo !== '' ? (string) $rawVideo : null
            );
            $formattedStart = $this->slotService->formatSlotInstantForDisplay($slot->start_time, $slot->timezone);
            $formattedEnd = $this->slotService->formatSlotInstantForDisplay($slot->end_time, $slot->timezone);

            return view(
                $this->adminViewPrefix . 'affirmation-slot.view',
                compact('slot', 'videoUrl', 'formattedStart', 'formattedEnd')
            );
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'affirmation-slots.index');
        }
    }

    /**
     * @return View|RedirectResponse|JsonResponse
     */
    public function index(): View|RedirectResponse|JsonResponse
    {
        try {
            return $this->dataTable->render($this->adminViewPrefix . 'affirmation-slot.index');
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'dashboard');
        }
    }

    /**
     * Generate-slots wizard for one affirmation (type = morning|evening).
     *
     * @return View|RedirectResponse
     */
    public function generateForm(string $type): View|RedirectResponse
    {
        $response = null;
        try {
            $canonical = AffirmationCanonicalType::tryFromRouteValue($type);
            if ($canonical === null) {
                $response = Redirect::route($this->adminRoutePrefix . 'affirmations.index')
                    ->withErrors(['error' => trans('affirmation.generate_invalid_type')]);
            } else {
                /** @var Affirmation|null $affirmation */
                $affirmation = $this->affirmationRepository->findByType($canonical->toDatabaseType());
                if ($affirmation === null) {
                    $response = Redirect::route($this->adminRoutePrefix . 'affirmations.index')
                        ->withErrors(['error' => trans('affirmation.type_not_found')]);
                } else {
                    $response = view($this->adminViewPrefix . 'affirmation-slot.generate', compact('affirmation'));
                }
            }
        } catch (\Throwable $th) {
            $response = $this->handleControllerError($th, $this->adminRoutePrefix . 'affirmations.index');
        }

        return $response;
    }

    /**
     * Preview slot schedule without DB writes.
     */
    public function previewSlots(AffirmationSlotPreviewRequest $request): JsonResponse
    {
        try {
            $payload = $this->slotService->previewSlots($request->validated());

            return ResponseFacade::json($payload);
        } catch (AffirmationSlotGenerationException $exception) {
            return $this->jsonUnprocessableEntity($exception->getMessage());
        } catch (\Throwable $throwable) {
            return $this->handleJsonError($throwable);
        }
    }

    /**
     * Persist previewed slots (removes existing slots for the affirmation first, then inserts).
     */
    public function saveGeneratedSlots(AffirmationSlotSaveGeneratedRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $videos = $request->file('video_slot', []);
            if (! is_array($videos)) {
                $videos = [];
            }
            $count = $this->slotService->saveGeneratedSlots(
                (int) $validated['affirmation_id'],
                $validated['slots'],
                $videos
            );
            $msg = trans('affirmationSlot.generation_success', ['count' => $count]);
            app('logging')->logInfo(msg: $msg, data: ['count' => $count]);
            $request->session()->flash('success', $msg);

            return ResponseFacade::json([
                'success' => true,
                'count' => $count,
                'message' => $msg,
                'redirect_url' => route($this->adminRoutePrefix . 'affirmation-slots.index'),
            ]);
        } catch (AffirmationSlotGenerationException|ZoomServiceException $exception) {
            return $this->jsonUnprocessableEntity($exception->getMessage());
        } catch (\Throwable $throwable) {
            return $this->handleJsonError($throwable);
        }
    }

    /**
     * @return JsonResponse
     */
    public function delete(Request $request, string $slotUuid): JsonResponse
    {
        $response = null;
        if (! $request->ajax()) {
            $response = ResponseFacade::json('Invalid request.', Response::HTTP_BAD_REQUEST);
        } else {
            DB::beginTransaction();
            try {
                $ok = $this->slotService->deleteSlotByUuid($slotUuid);
                if (! $ok) {
                    DB::rollBack();
                    $response = ResponseFacade::json(trans('affirmationSlot.not_found'), Response::HTTP_NOT_FOUND);
                } else {
                    DB::commit();

                    $msg = trans('common.delete_successfully', ['module' => $this->moduleName]);
                    app('logging')->logInfo(msg: $msg, uuid: $slotUuid);

                    $response = ResponseFacade::json($msg, Response::HTTP_OK);
                }
            } catch (\Throwable $th) {
                DB::rollBack();
                app('logging')->logErr($th);

                $response = ResponseFacade::json(
                    trans('common.something_wrong'),
                    Response::HTTP_INTERNAL_SERVER_ERROR
                );
            }
        }

        return $response;
    }
}
