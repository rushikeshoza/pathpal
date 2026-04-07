<?php

namespace App\Http\Middleware;

use App\Enums\AdminEnum;
use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class RedirectIfAuthenticated
 *
 * Middleware to redirect authenticated users.
 *
 * @package App\Http\Middleware
 */
class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request The HTTP request.
     * @param Closure $next The closure for the next middleware in the pipeline.
     * @param string ...$guards The authentication guards.
     *
     * @return Response
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                if ($guard === AdminEnum::GuardName->value) {
                    return Redirect::route(AdminEnum::GuardName->value . '.dashboard');
                } else {
                    return redirect(RouteServiceProvider::HOME);
                }
            }
        }

        return $next($request);
    }
}
