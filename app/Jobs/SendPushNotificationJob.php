<?php

namespace App\Jobs;

use App\Models\PushSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

/**
 * Queued job that sends web-push notifications to every subscription of one user.
 */
class SendPushNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create the queued push-notification job payload.
     *
     * @param array<string, mixed> $payload
     */
    public function __construct(
        public int $userId,
        public array $payload,
    ) {
    }

    /**
     * Deliver the push payload to every active subscription for the target user.
     */
    public function handle(): void
    {
        $subscriptions = PushSubscription::query()
            ->where('user_id', $this->userId)
            ->get();

        if ($subscriptions->isEmpty()) {
            return;
        }

        $vapidConfiguration = $this->getVapidConfiguration();

        if ($vapidConfiguration === null) {
            return;
        }

        try {
            $webPush = new WebPush([
                'VAPID' => $vapidConfiguration,
            ]);
            $payload = json_encode($this->payload);

            foreach ($subscriptions as $subscription) {
                $webPush->queueNotification(
                    $this->createSubscription($subscription),
                    $payload,
                );
            }

            foreach ($webPush->flush() as $report) {
                $this->handleDeliveryReport($report);
            }
        } catch (\Throwable $exception) {
            Log::warning('Push notification delivery failed before completion.', [
                'user_id' => $this->userId,
                'message' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Convert a stored push-subscription model into the WebPush library format.
     */
    private function createSubscription(PushSubscription $subscription): Subscription
    {
        return Subscription::create([
            'endpoint' => $subscription->endpoint,
            'keys' => [
                'p256dh' => $subscription->public_key,
                'auth' => $subscription->auth_token,
            ],
        ]);
    }

    /**
     * Log failed deliveries and remove expired subscriptions.
     */
    private function handleDeliveryReport(object $report): void
    {
        if (! $report->isSuccess()) {
            Log::warning('Web push delivery failed.', [
                'user_id' => $this->userId,
                'endpoint' => $report->getEndpoint(),
                'reason' => $report->getReason(),
            ]);
        }

        if ($report->isSubscriptionExpired()) {
            PushSubscription::query()
                ->where('endpoint', $report->getEndpoint())
                ->delete();
        }
    }

    /**
     * Resolve the VAPID configuration required to sign outgoing push payloads.
     *
     * @return array{subject: mixed, publicKey: mixed, privateKey: mixed}|null
     */
    private function getVapidConfiguration(): ?array
    {
        $publicKey = config('services.vapid.public_key');
        $privateKey = config('services.vapid.private_key');
        $subject = config('services.vapid.subject');

        if (! $publicKey || ! $privateKey || ! $subject) {
            Log::warning('Push notification skipped because VAPID configuration is incomplete.', [
                'user_id' => $this->userId,
            ]);

            return null;
        }

        return [
            'subject' => $subject,
            'publicKey' => $publicKey,
            'privateKey' => $privateKey,
        ];
    }
}
