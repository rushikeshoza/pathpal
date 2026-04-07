<?php

namespace App\Providers;

use App\Services\PermissionService;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Application;

/**
 * Class AuthServiceProvider
 *
 * Service provider for authentication and authorization services.
 *
 * @package App\Providers
 */
class AuthServiceProvider extends ServiceProvider
{
    /**
     * Create a new authentication service provider instance.
     *
     * @param Application $app
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        try {
            Gate::before(function ($user, $ability) {
                // Super admin
                if ($user->is_super_admin) {
                    return true;
                }

                return app(PermissionService::class)
                    ->userHasPermission($user, $ability);
            });
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
