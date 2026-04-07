<?php declare(strict_types=1);

// app/View/Composers/HeaderComposer.php

namespace App\View\Composers;

use App\Models\User;
use App\Services\Workplace\WorkplaceServicesFrontendService;
use Illuminate\View\View;

/**
 * Class HeaderComposer
 *
 * Binds workplace services data to the header component.
 */
class HeaderComposer
{
    /**
     * @param WorkplaceServicesFrontendService $workplaceServicesFrontendService
     */
    public function __construct(
        private readonly WorkplaceServicesFrontendService $workplaceServicesFrontendService
    ) {
    }

    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view): void
    {
        /** @var User|null $user */
        $user = auth()->user();

        $isWorkplaceUser = $user && $this->workplaceServicesFrontendService->isWorkplaceUser($user);
        
        $workplaceServices = $isWorkplaceUser
            ? $this->workplaceServicesFrontendService->getServicesForUser($user)
            : collect();

        $view->with('isWorkplaceUser', $isWorkplaceUser);
        $view->with('workplaceServices', $workplaceServices);
    }
}
