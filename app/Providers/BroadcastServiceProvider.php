<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

/**
 * Class BroadcastServiceProvider
 *
 * Service provider for configuring and bootstrapping the Laravel Broadcasting feature.
 *
 * @package App\Providers
 */
class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Configure and set up broadcasting routes.
        Broadcast::routes();

        // Include the channel routes from the specified file.
        require_once base_path('routes/channels.php');
    }
}
