<?php declare(strict_types=1);

// app/Exceptions/SubscriptionPlanPricingUpdateException.php

namespace App\Exceptions;

use RuntimeException;

/**
 * Domain failure while updating subscription plan pricing or Stripe sync.
 */
final class SubscriptionPlanPricingUpdateException extends RuntimeException
{
}
