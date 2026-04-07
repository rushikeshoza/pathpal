<?php declare(strict_types=1);
// app/Repositories/Frontend/WebhookRepository.php

namespace App\Repositories\Frontend;

use App\Models\StripeWebhookEvent;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Class WebhookRepository
 *
 * Repository for managing Stripe webhook events.
 *
 * @package App\Repositories\Frontend
 */
class WebhookRepository extends BaseRepository
{
    /**
     * WebhookRepository constructor.
     *
     * @param StripeWebhookEvent $model
     */
    public function __construct(StripeWebhookEvent $model)
    {
        parent::__construct($model);
    }

    /**
     * Create a new Stripe webhook event record.
     *
     * @param  array  $payload
     * @return Model
     */
    public function create(array $payload): Model
    {
        if (empty($payload['uuid'])) {
            $payload['uuid'] = (string)Str::uuid();
        }

        return parent::create($payload);
    }

    /**
     * Find a Stripe webhook event record by its Stripe Event ID.
     *
     * @param  string  $stripeEventId
     * @return StripeWebhookEvent|null
     */
    public function findByStripeEventId(string $stripeEventId): ?StripeWebhookEvent
    {
        return $this->model->where('stripe_event_id', '=', $stripeEventId)->first();
    }

    /**
     * Update an existing Stripe webhook event record by its Stripe Event ID.
     *
     * @param  string  $stripeEventId
     * @param  array   $data
     * @return bool
     */
    public function updateByStripeEventId(string $stripeEventId, array $data): bool
    {
        return (bool)$this->model->where('stripe_event_id', '=', $stripeEventId)->update($data);
    }
}
