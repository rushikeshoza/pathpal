<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Workplace\WorkplaceServicesFrontendService;
use App\Enums\WorkplaceServiceTypeEnum;
use Illuminate\View\View;

/**
 * Class WorkplaceServiceController
 *
 * Handles requests for workplace-specific services content pages.
 */
class WorkplaceServiceController extends Controller
{
    /**
     * @param WorkplaceServicesFrontendService $workplaceServicesFrontendService
     */
    public function __construct(
        private readonly WorkplaceServicesFrontendService $workplaceServicesFrontendService
    ) {
    }

    /**
     * Display the content of a specific workplace service.
     *
     * @param  string  $uuid
     * @return View
     */
    public function show(string $uuid): View
    {
        $user = auth()->user();
        $service = $this->workplaceServicesFrontendService->getServiceByUuid($user, $uuid);

        if (!$service || $service->serviceType !== WorkplaceServiceTypeEnum::CONTENT->value) {
            abort(404);
        }

        return view('frontend.workplace.get-started', [
            'service' => $service,
        ]);
    }
}
