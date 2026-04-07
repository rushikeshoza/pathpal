<?php declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\UserStatusEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWebUserIsActive
{
    /**
     * Ensure authenticated web users are allowed to access the application.
     *
     * This blocks users with INACTIVE/SUSPENDED status and invalidates their
     * session to prevent further access without requiring a fresh login.
     *
     * @param Request $request
     * @param Closure(Request): (Response) $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth('web')->user();

        if (! $user) {
            return $next($request);
        }

        $shouldBlock = match ($user->status) {
            UserStatusEnum::INACTIVE->value, UserStatusEnum::SUSPENDED->value => true,
            default => false,
        };

        if (! $shouldBlock) {
            return $next($request);
        }

        auth('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $message = trans('validation.blocked', [
            'attribute' => route('frontend.help.center'),
        ]);

        return $request->expectsJson()
            ? response()->json(['message' => $message], 403)
            : redirect()
                ->route('frontend.login')
                ->with('error', $message);
    }
}

