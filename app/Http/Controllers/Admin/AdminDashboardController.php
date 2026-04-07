<?php

namespace App\Http\Controllers\Admin;

use Throwable;

/**
 * Class AdminDashboardController
 *
 * Controller for managing admin dashboard functionality.
 */
class AdminDashboardController extends AdminBaseController
{
    /**
     * Display the admin dashboard.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return view($this->adminViewPrefix . 'dashboard.index');
        } catch (Throwable $th) {
            app('logging')->logErr($th);
            return $this->handleControllerError($th, $this->adminRoutePrefix . "admin.dashboard");
        }
    }
}
