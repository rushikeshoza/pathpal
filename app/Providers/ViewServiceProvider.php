<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades;
use App\Enums\AdminEnum;
use App\Enums\PermissionEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // ...
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Facades\View::composer('*', function (View $view): void {
            $logedInUser = Auth::guard(AdminEnum::GuardName->value)->user();
            $viewName = $view->name();
            if (
                $logedInUser !== null
                && is_string($viewName)
                && str_starts_with($viewName, 'admin.')
            ) {
                Auth::shouldUse(AdminEnum::GuardName->value);
            }

            $permissionSlugs = PermissionEnum::Slugs->getAll();
            $view->with(compact('logedInUser', 'permissionSlugs'));
        });
    }
}
