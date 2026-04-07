<?php declare(strict_types=1);
// app/Observers/WorkshopObserver.php

namespace App\Observers;

use App\Enums\WorkshopStatusEnum;
use App\Jobs\SendWorkshopAlertNotificationsJob;
use App\Models\Workshop;

/**
 * Class WorkshopObserver
 *
 * Observes workshop model changes to trigger notifications.
 *
 * @package App\Observers
 */
class WorkshopObserver
{
    /**
     * Handle the Workshop "created" event.
     *
     * @param  Workshop $workshop
     * @return void
     */
    public function created(Workshop $workshop): void
    {
        // If created directly as PUBLISHED and is future.
        if ($workshop->status === WorkshopStatusEnum::Published->value &&
            $workshop->start_time->isFuture()
        ) {
            SendWorkshopAlertNotificationsJob::dispatch($workshop);
        }
    }
}
