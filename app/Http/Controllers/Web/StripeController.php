<?php declare(strict_types=1);
// app/Http/Controllers/Web/StripeController.php

namespace App\Http\Controllers\Web;

use App\Contracts\StripeService;
use App\Contracts\IWorkshopBookingService;
use App\Http\Controllers\Web\FrontendBaseController;
use App\Models\User;
use App\Repositories\Frontend\WorkshopRepository;
use App\Repositories\Frontend\SubscriptionPlanRepository;
use App\Repositories\Frontend\UserSubscriptionRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class StripeController
 *
 * Controller for handling Stripe Checkout.
 *
 * @package App\Http\Controllers\Web
 */
class StripeController extends FrontendBaseController
{
    /** @var StripeService */
    private StripeService $stripeService;

    /** @var IWorkshopBookingService */
    private IWorkshopBookingService $workshopBookingService;

    /** @var UserSubscriptionRepository */
    private UserSubscriptionRepository $userSubscriptionRepository;

    /** @var WorkshopRepository */
    private WorkshopRepository $workshopRepository;

    /** @var SubscriptionPlanRepository */
    private SubscriptionPlanRepository $subscriptionPlanRepository;

    /**
     * StripeController constructor.
     *
     * @param StripeService              $stripeService
     * @param IWorkshopBookingService    $workshopBookingService
     * @param WorkshopRepository          $workshopRepository
     * @param SubscriptionPlanRepository $subscriptionPlanRepository
     */
    public function __construct(
        StripeService $stripeService,
        IWorkshopBookingService $workshopBookingService,
        WorkshopRepository $workshopRepository,
        SubscriptionPlanRepository $subscriptionPlanRepository,
        UserSubscriptionRepository $userSubscriptionRepository
        )
    {
        $this->stripeService = $stripeService;
        $this->workshopBookingService = $workshopBookingService;
        $this->workshopRepository = $workshopRepository;
        $this->subscriptionPlanRepository = $subscriptionPlanRepository;
        $this->userSubscriptionRepository = $userSubscriptionRepository;
    }

    /**
     * Resolve the authenticated web user for static analysis and type safety.
     *
     * @return User|null
     */
    private function currentWebUser(): ?User
    {
        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }

    /**
     * Redirect to Stripe Checkout for a Workshop.
     *
     * @param string $uuid
     * @return RedirectResponse
     */
    public function checkoutWorkshop(string $uuid): RedirectResponse
    {
        try {
            $user = $this->currentWebUser();
            if ($user === null) {
                return redirect()->route('frontend.login');
            }
            /** @var \App\Models\Workshop $workshop */
            $workshop = $this->workshopRepository->findByUuid($uuid);

            // 1. Validate general eligibility (capacity, date, etc.)
            $this->workshopBookingService->validateEligibility($workshop, (int)$user->id);

            // 2. CHECK CREDITS: If available, book for free instead of showing Stripe
            if ($this->userSubscriptionRepository->hasAvailableCredits((int)$user->id)) {
                $this->workshopBookingService->bookFreeWorkshop((int)$user->id, (int)$workshop->id);

                return redirect()->back()->with([
                    'success' => __('workshop.messages.booking_success'),
                    'auto_dismiss' => true
                ]);
            }

            // 3. Normal Stripe flow if no credits
            $session = $this->stripeService->createWorkshopCheckoutSession($user, $workshop, url()->previous());
            return redirect()->away($session->url);

        } catch (\Exception $th) {
            $message = str_contains($th->getMessage(), 'No query results')
                ? __('workshop.messages.not_found')
                : $th->getMessage();
            return redirect()->back()->with(['error' => $message, 'auto_dismiss' => true]);
        } catch (Throwable $th) {
            Log::error('Unexpected checkout error: ' . $th->getMessage());
            return redirect()->back()->with([
              'error' => __('workshop.messages.booking_failed'),
              'auto_dismiss' => true
            ]);
        }
    }

    /**
     * Redirect to Stripe Checkout for a Subscription Plan.
     *
     * @param string $uuid
     * @return RedirectResponse
     */
    public function checkoutSubscription(string $uuid): RedirectResponse
    {
        $user = $this->currentWebUser();
        if ($user === null) {
            return redirect()->route('frontend.login');
        }

        try {
            /** @var \App\Models\SubscriptionPlan $plan */
            $plan = $this->subscriptionPlanRepository->findByUuid($uuid);
            $session = $this->stripeService->createSubscriptionCheckoutSession($user, $plan, url()->previous());

            return redirect()->away($session->url);
        } catch (Throwable $th) {
            return $this->redirectSubscriptionCheckoutFailure($th);
        }
    }

    /**
     * Map checkout failures to a back redirect with a safe user-facing message.
     *
     * @param Throwable $th Caught error from repository or Stripe session creation.
     */
    private function redirectSubscriptionCheckoutFailure(Throwable $th): RedirectResponse
    {
        $message = $this->subscriptionCheckoutExceptionMessage($th);
        if ($message !== null) {
            return redirect()->back()->with(['error' => $message, 'auto_dismiss' => true]);
        }

        Log::error('Unexpected subscription checkout error: ' . $th->getMessage());

        return redirect()->back()->with([
            'error' => 'Subscription checkout failed. Please try again.',
            'auto_dismiss' => true,
        ]);
    }

    /**
     * @param Throwable $th
     * @return string|null User-facing string for generic exceptions; null triggers generic failure copy.
     */
    private function subscriptionCheckoutExceptionMessage(Throwable $th): ?string
    {
        if (! $th instanceof \Exception) {
            return null;
        }

        return str_contains($th->getMessage(), 'No query results')
            ? 'Subscription plan not found.'
            : $th->getMessage();
    }

    /**
     * Handle Stripe success redirect.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function success(Request $request): RedirectResponse
    {
        $sessionId = $request->query('session_id');
        $returnUrl = $request->query('return_url');

        // Ensure the return URL is internal
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);
        $returnHost = parse_url($returnUrl ?? '', PHP_URL_HOST);

        if (!$returnUrl || !$returnHost || $returnHost !== $appHost) {
            $returnUrl = route('frontend.workshops.index');
        }

        if (!$sessionId) {
            return redirect($returnUrl);
        }

        try {
            // Retrieve session from Stripe to confirm it actually exists (invalid/fake ID check)
            $session = $this->stripeService->getCheckoutSession($sessionId);

            // Verify payment status - ensure the booking is actually confirmed before showing success
            if ($session->payment_status !== 'paid') {
                return redirect($returnUrl);
            }

            return redirect($returnUrl)
                ->with(['success' => __('workshop.messages.booking_success'), 'auto_dismiss' => true]);

        } catch (Throwable $th) {
            // If the retrieve call fails, it's either an invalid session ID or a connection issue
            Log::error('Stripe session verification failed: ' . $th->getMessage());
            return redirect()->route('frontend.workshops.index')->with([
              'error' => __('workshop.messages.booking_failed'),
              'auto_dismiss' => true
            ]);
        }
    }

    /**
     * Handle Stripe cancel redirect.
     *
     * @return RedirectResponse
     */
    public function cancel(): RedirectResponse
    {
        return redirect()->route('frontend.workshops.index')
            ->with(['error' => __('workshop.messages.payment_failed'), 'auto_dismiss' => true]);
    }
}
