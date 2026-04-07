<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdminEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * Class AdminBaseController
 *
 * Base controller for admin-related functionality.
 */
class AdminBaseController extends Controller
{
    /**
     * @var string $adminViewPrefix The view prefix for admin-related views.
     */
    protected $adminViewPrefix = AdminEnum::ViewPrefix->value;

    /**
     * @var string $adminRoutePrefix The route prefix for admin-related routes.
     */
    protected $adminRoutePrefix = AdminEnum::ViewPrefix->value;

    /**
     * @var string $moduleName The name of the module.
     */
    protected $moduleName;

    /**
     * Handles exceptions thrown in controller actions and redirects to a fallback route with error messages.
     *
     * This method logs the exception and returns a redirect response to the specified route
     * with the exception message as a validation error.
     *
     * @param \Throwable $th            The caught exception or error.
     * @param string     $redirectRoute The named route to redirect to on error.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function handleControllerError(\Throwable $th, string $redirectRoute): RedirectResponse
    {
        app('logging')->logErr($th);
        return Redirect::route($redirectRoute)
            ->withErrors(['errors' => $th->getMessage()])->withInput();
    }

    protected function redirectToRouteWithError(string $route, string $message): RedirectResponse
    {
        return Redirect::route($route)->withErrors(['errors' => $message]);
    }

    protected function redirectBackWithError(string $message): RedirectResponse
    {
        return Redirect::back()->withErrors(['errors' => $message]);
    }

    protected function redirectBackWithSuccess(string $message): RedirectResponse
    {
        return Redirect::back()->with('success', $message);
    }

    /**
     * @param \Throwable $th
     * @param int        $statusCode HTTP status for the JSON response.
     */
    protected function handleJsonError(
        \Throwable $th,
        int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR,
    ): JsonResponse {
        app('logging')->logErr($th);
        return response()->json(
            ['message' => trans('common.something_wrong')],
            $statusCode
        );
    }

    /**
     * JSON 422 for validation-style domain errors (preview/save flows).
     */
    protected function jsonUnprocessableEntity(string $message): JsonResponse
    {
        return response()->json(['message' => $message], Response::HTTP_UNPROCESSABLE_ENTITY);
    }

}
