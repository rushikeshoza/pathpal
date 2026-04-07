<?php declare(strict_types=1);
// app/Traits/NotificationTrait.php

namespace App\Traits;

/**
 * Trait NotificationTrait
 *
 * Houses module-specific URL resolution logic to keep the NotificationService clean.
 *
 * @package App\Traits
 */
trait NotificationTrait
{
    /**
     * Handle all Workshop-related redirections.
     *
     * @param  array  $data
     * @return string
     */
    private function resolveWorkshopUrl(array $data): string
    {
        $action = $data['action'] ?? '';
        $id     = $data['module_id'] ?? '';

        return match ($action) {
            'VIEW_DETAIL' => route('frontend.workshops.detail', ['uuid' => $id]),
            default       => route('frontend.workshops.index'),
        };
    }
}
