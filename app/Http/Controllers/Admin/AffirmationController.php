<?php declare(strict_types=1);

// app/Http/Controllers/Admin/AffirmationController.php

namespace App\Http\Controllers\Admin;

use App\DataTables\AffirmationDataTable;
use App\Http\Requests\Affirmation\AffirmationToggleRequest;
use App\Http\Requests\Affirmation\AffirmationUpdateRequest;
use App\Repositories\CoachRepository;
use App\Repositories\TimezoneRepository;
use App\Services\AffirmationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Enums\AffirmationCanonicalType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Illuminate\View\View;

/**
 * System affirmations: two seeded rows only; update + toggle; no create/delete.
 */
class AffirmationController extends AdminBaseController
{
    /**
     * @param AffirmationService   $affirmationService
     * @param AffirmationDataTable $affirmationDataTable
     * @param CoachRepository      $coachRepository
     */
    public function __construct(
        protected AffirmationService $affirmationService,
        protected AffirmationDataTable $affirmationDataTable,
        protected CoachRepository $coachRepository,
        protected TimezoneRepository $timezoneRepository,
    ) {
        $this->moduleName = trans('affirmation.module_name');
    }

    /**
     * @return View|RedirectResponse|JsonResponse
     */
    public function index(Request $request): View|RedirectResponse|JsonResponse
    {
        try {
            // DataTables server-side AJAX sends `draw`; do not short-circuit with the admin list payload
            // (that shape lacks recordsTotal/recordsFiltered and uses background_image_url vs background_image).
            if ($request->wantsJson() && ! $request->has('draw')) {
                return ResponseFacade::json(['data' => $this->affirmationService->getAdminIndexPayload()]);
            }

            return $this->affirmationDataTable->render($this->adminViewPrefix . 'affirmation.index');
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'dashboard');
        }
    }

    /**
     * @return View|RedirectResponse|JsonResponse
     */
    public function edit(string $type, Request $request): View|RedirectResponse|JsonResponse
    {
        $affirmation = $this->affirmationService->findByCanonicalType($type);
        if ($affirmation === null) {
            return $this->affirmationTypeNotFoundResponse($request);
        }

        try {
            $coaches = $this->coachRepository->query(['id', 'coach_name'])->orderBy('coach_name')->get();
            $timezones = $this->timezoneRepository->getDropdownList();
            $rawBg = $affirmation->getAttributes()['background_image'] ?? null;
            $backgroundImageUrl = $this->affirmationService->getBackgroundImageUrl(
                $rawBg !== null && $rawBg !== '' ? (string) $rawBg : null
            );
            $canonical = AffirmationCanonicalType::tryFromRouteValue($type);
            $routeType = $canonical !== null ? $canonical->value : strtolower($type);

            return view(
                $this->adminViewPrefix . 'affirmation.edit',
                compact('affirmation', 'coaches', 'timezones', 'backgroundImageUrl', 'routeType')
            );
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'affirmations.index');
        }
    }

    /**
     * @return RedirectResponse|JsonResponse
     */
    public function update(string $type, AffirmationUpdateRequest $request): RedirectResponse|JsonResponse
    {
        $response = null;
        DB::beginTransaction();
        try {
            $ok = $this->affirmationService->updateConfigurationByCanonicalType($type, $request->validated());
            if (! $ok) {
                DB::rollBack();
                $response = $this->affirmationTypeNotFoundResponse($request);
            } else {
                DB::commit();

                $msg = trans('common.update_successfully', ['module' => $this->moduleName]);
                app('logging')->logInfo(msg: $msg, data: $request->validated());

                if ($request->wantsJson()) {
                    $fresh = $this->affirmationService->findByCanonicalType($type);

                    $response = ResponseFacade::json([
                        'message' => $msg,
                        'data' => $fresh !== null
                            ? $this->affirmationService->serializeAffirmationForAdmin($fresh)
                            : null,
                    ]);
                } else {
                    $response = Redirect::route($this->adminRoutePrefix . 'affirmations.index')
                        ->with('success', $msg);
                }
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $response = $this->handleControllerError($th, $this->adminRoutePrefix . 'affirmations.index');
        }

        return $response;
    }

    /**
     * @return RedirectResponse|JsonResponse
     */
    public function toggle(string $type, AffirmationToggleRequest $request): RedirectResponse|JsonResponse
    {
        $isActive = (bool) $request->validated()['is_active'];
        $response = null;
        DB::beginTransaction();
        try {
            $ok = $this->affirmationService->toggleActiveByCanonicalType($type, $isActive);
            if (! $ok) {
                DB::rollBack();
                $response = $this->affirmationTypeNotFoundResponse($request);
            } else {
                DB::commit();

                $msg = trans('affirmation.toggle_success');
                app('logging')->logInfo(msg: $msg, data: ['type' => $type, 'is_active' => $isActive]);

                if ($request->wantsJson()) {
                    $canonical = AffirmationCanonicalType::tryFromRouteValue($type);

                    $response = ResponseFacade::json([
                        'message' => $msg,
                        'data' => [
                            'type' => $canonical !== null ? $canonical->value : strtolower($type),
                            'is_active' => $isActive,
                        ],
                    ]);
                } else {
                    $response = Redirect::route($this->adminRoutePrefix . 'affirmations.index')
                        ->with('success', $msg);
                }
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $response = $this->handleControllerError($th, $this->adminRoutePrefix . 'affirmations.index');
        }

        return $response;
    }

    /**
     * @return View|RedirectResponse|JsonResponse
     */
    public function view(string $type, Request $request): View|RedirectResponse|JsonResponse
    {
        $affirmation = $this->affirmationService->findByCanonicalType($type);
        if ($affirmation === null) {
            return $this->affirmationTypeNotFoundResponse($request);
        }

        try {
            $rawBg = $affirmation->getAttributes()['background_image'] ?? null;
            $backgroundImageUrl = $this->affirmationService->getBackgroundImageUrl(
                $rawBg !== null && $rawBg !== '' ? (string) $rawBg : null
            );
            $canonical = AffirmationCanonicalType::tryFromRouteValue($type);
            $routeType = $canonical !== null ? $canonical->value : strtolower($type);

            return view(
                $this->adminViewPrefix . 'affirmation.view',
                compact('affirmation', 'backgroundImageUrl', 'routeType')
            );
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'affirmations.index');
        }
    }

    /**
     * @return JsonResponse|RedirectResponse
     */
    private function affirmationTypeNotFoundResponse(Request $request): JsonResponse|RedirectResponse
    {
        $message = trans('affirmation.type_not_found');

        if ($request->wantsJson()) {
            return ResponseFacade::json(['message' => $message], 404);
        }

        return Redirect::route($this->adminRoutePrefix . 'affirmations.index')->withErrors(['error' => $message]);
    }
}
