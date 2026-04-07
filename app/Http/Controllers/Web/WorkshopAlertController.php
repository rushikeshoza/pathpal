<?php declare(strict_types=1);
// app/Http/Controllers/Web/WorkshopAlertController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Web\FrontendBaseController;
use App\Services\Workshop\WorkshopAlertService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class WorkshopAlertController
 *
 * Handles user requests to subscribe to workshop alerts.
 *
 * @package App\Http\Controllers\Web
 */
class WorkshopAlertController extends FrontendBaseController
{
    /**
     * @var WorkshopAlertService
     */
    private WorkshopAlertService $alertService;

    /**
     * WorkshopAlertController constructor.
     *
     * @param WorkshopAlertService $alertService
     */
    public function __construct(WorkshopAlertService $alertService)
    {
        $this->alertService = $alertService;
    }

    /**
     * Store a new workshop alert subscription for the authenticated user.
     *
     * @return JsonResponse
     */
    public function store(): JsonResponse
    {
        try {
            $userId = (int) Auth::id();

            $registered = $this->alertService->registerAlert($userId);

            if (!$registered) {
                return $this->sendResponse([
                    'success' => false,
                    'message' => __('workshop.messages.already_registered_alert'),
                ]);
            }

            return $this->sendResponse([
                'success' => true,
                'message' => __('workshop.messages.alert_registered_success'),
            ]);

        } catch (Throwable $th) {
            Log::error('WorkshopAlertController store error: ' . $th->getMessage());

            return $this->sendResponse([
                'success' => false,
                'message' => __('workshop.messages.alert_registration_failed'),
            ], 200, 500);
        }
    }
}
