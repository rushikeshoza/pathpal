<?php declare(strict_types=1);
// app/Http/Controllers/Web/WebhookController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\StripeWebhookEvent;
use App\Contracts\IWebhookService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use App\Repositories\Frontend\WebhookRepository;
use Stripe\Exception\SignatureVerificationException;

use Stripe\Webhook;
use Throwable;

/**
 * Class WebhookController
 *
 * Controller for handling incoming Stripe Webhooks.
 *
 * @package App\Http\Controllers\Web
 */
class WebhookController extends Controller
{
    /** @var IWebhookService */
    private IWebhookService $webhookService;

    /** @var WebhookRepository */
    private WebhookRepository $webhookRepository;

    /**
     * WebhookController constructor.
     *
     * @param IWebhookService   $webhookService
     * @param WebhookRepository $webhookRepository
     */
    public function __construct(IWebhookService $webhookService, WebhookRepository $webhookRepository)
    {
        $this->webhookService = $webhookService;
        $this->webhookRepository = $webhookRepository;
    }

    /**
     * Handle incoming Stripe webhook.
     *
     * @param Request $request
     * @return Response
     */
    public function handle(Request $request): Response
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');
        $response = response('Webhook Handled', 200);

        try {
            $event = Webhook::constructEvent($payload, (string)$sigHeader, (string)$endpointSecret);
        } catch (\UnexpectedValueException $e) {
            return response('Invalid payload', 400);
        } catch (SignatureVerificationException $e) {
            return response('Invalid signature', 400);
        }

        try {
            $this->webhookService->processEvent($event->toArray());

            $this->webhookRepository->updateByStripeEventId($event->id, [
                'processed' => true,
                'processed_at' => now(),
            ]);

        } catch (Throwable $e) {
            Log::error('Stripe webhook processing failed: ' . $e->getMessage());
            $this->webhookRepository->updateByStripeEventId($event->id, [
                'processed' => false,
                'error_message' => $e->getMessage(),
            ]);
            $response = response('Webhook processing failed', 500);
        }

        return $response;
    }
}
