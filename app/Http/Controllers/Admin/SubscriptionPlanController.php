<?php declare(strict_types=1);

// app/Http/Controllers/Admin/SubscriptionPlanController.php

namespace App\Http\Controllers\Admin;

use App\Contracts\AdminSubscriptionPlanPricingServiceInterface;
use App\DataTables\SubscriptionPlanDataTable;
use App\Exceptions\SubscriptionPlanPricingUpdateException;
use App\Http\Requests\SubscriptionPlan\UpdateSubscriptionPlanPricingRequest;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\RedirectResponse;
use Throwable;

final class SubscriptionPlanController extends AdminBaseController
{
    private const ROUTE_INDEX = 'admin.subscription-plans.index';

    private const ROUTE_FALLBACK = 'admin.dashboard';

    /**
     * @param AdminSubscriptionPlanPricingServiceInterface $pricingService
     */
    public function __construct(
        private readonly AdminSubscriptionPlanPricingServiceInterface $pricingService,
    ) {
        $this->moduleName = 'Subscription & Payment Management';
    }

    /**
     * @return ViewContract|RedirectResponse|mixed
     */
    public function index(SubscriptionPlanDataTable $dataTable): mixed
    {
        try {
            return $dataTable->render('admin.subscription-plans.index');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, self::ROUTE_FALLBACK);
        }
    }

    /**
     * @param string $planUuid Plan UUID from route.
     * @return ViewContract|RedirectResponse
     */
    public function edit(string $planUuid): ViewContract|RedirectResponse
    {
        try {
            $plan = $this->pricingService->getEditablePlan($planUuid);
            if ($plan === null) {
                return $this->redirectToRouteWithError(
                    self::ROUTE_FALLBACK,
                    trans('subscription_plans.errors.plan_not_found'),
                );
            }

            return view('admin.subscription-plans.edit', ['plan' => $plan]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, self::ROUTE_FALLBACK);
        }
    }

    /**
     * @param UpdateSubscriptionPlanPricingRequest $request  Validated pricing payload.
     * @param string                               $planUuid Plan UUID from route.
     * @return RedirectResponse
     */
    public function update(
        UpdateSubscriptionPlanPricingRequest $request,
        string $planUuid,
    ): RedirectResponse {
        $changed = false;

        try {
            $changed = $this->pricingService->updatePricing($planUuid, $request->validatedPricingPayload());
        } catch (SubscriptionPlanPricingUpdateException $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        } catch (Throwable $th) {
            return $this->handleControllerError($th, self::ROUTE_FALLBACK);
        }

        $messageKey = $changed
            ? 'subscription_plans.messages.updated'
            : 'subscription_plans.messages.unchanged';

        return redirect()->route(self::ROUTE_INDEX)
            ->with('success', trans($messageKey));
    }
}
