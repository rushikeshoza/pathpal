<?php declare(strict_types=1);

// app/Http/Middleware/WorkplaceEmployeeListAccessMiddleware.php

namespace App\Http\Middleware;

use App\Models\AdminUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authorizes access to the admin workplace employee listing (global or scoped by workplace UUID).
 */
class WorkplaceEmployeeListAccessMiddleware
{
    private const GUARD = 'admin';

    /**
     * @param Request $request
     * @param Closure(Request): Response $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth(self::GUARD)->user();
        if (!$user instanceof AdminUser) {
            abort(Response::HTTP_UNAUTHORIZED);
        }

        if ($user->can('users-list')) {
            return $next($request);
        }

        $workplaceUuid = trim((string) $request->route('workplaceUuid', ''));
        if ($workplaceUuid === '') {
            $workplaceUuid = trim((string) $request->query('workplace', $request->query('workplaceUuid', '')));
        }

        if ($workplaceUuid !== '' && $user->can('workplaces-view-employees')) {
            return $next($request);
        }

        abort(Response::HTTP_FORBIDDEN);
    }
}
