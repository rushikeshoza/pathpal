<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\FrontendEnum;
use App\Http\Controllers\Controller;
use App\Traits\HelperTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Redirect;
use Throwable;

/**
 * Class FrontendBaseController
 *
 * Base controller for frontend-related functionality.
 */
class FrontendBaseController extends Controller
{
    use HelperTrait;
    /**
     * @var string $frontendViewPrefix The view prefix for frontend-related views.
     */
    protected $frontendViewPrefix = FrontendEnum::ViewPrefix->value;

    /**
     * @var string $frontendRoutePrefix The route prefix for frontend-related routes.
     */
    protected $frontendRoutePrefix = FrontendEnum::ViewPrefix->value;

    /**
     * @var string $moduleName The name of the module.
     */
    protected $moduleName;

    /**
     * Handles exceptions thrown in controller actions and redirects or returns JSON on error.
     *
     * This method logs the exception and returns a redirect response or a JSON response
     * depending on the request type.
     *
     * @param Throwable $th            The caught exception or error.
     * @param string    $redirectRoute The named route to redirect to on error.
     * @param mixed     ...$params     The parameters to pass to the route.
     *
     * @return RedirectResponse|JsonResponse
     */
    protected function handleControllerError(
        Throwable $th,
        string $redirectRoute,
        ...$params
    ): RedirectResponse|JsonResponse {
        app('logging')->logErr($th);

        if (request()->ajax()) {
            return response()->json([
                'success' => false,
                'error' => trans('common.something_went_wrong'),
            ], 500);
        }

        return Redirect::route($redirectRoute, $params)
            ->withErrors(['errors' => trans('common.something_went_wrong')])->withInput();
    }

    /**
     * Send a standardized JSON response for frontend requests.
     *
     * @param array $result
     * @param int   $successCode
     * @param int   $errorCode
     * @return JsonResponse
     */
    protected function sendResponse(array $result, int $successCode = 200, int $errorCode = 400): JsonResponse
    {
        return response()->json([
            'status' => $result['success'] ? 'success' : 'error',
            'message' => $result['message'],
            'is_match' => $result['is_match'] ?? false,
            'data' => $result['data'] ?? null,
        ], $result['success'] ? $successCode : $errorCode);
    }
}
