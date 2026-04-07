<?php declare(strict_types=1);
// app/Http/Controllers/Web/Notification/NotificationController.php

namespace App\Http\Controllers\Web\Notification;

use App\Http\Controllers\Web\FrontendBaseController;
use App\Models\Notification;
use App\Services\Notification\NotificationService;
use Illuminate\Http\RedirectResponse;

/**
 * Class NotificationController
 *
 * Handles web-based notification operations like dynamic redirection.
 *
 * @package App\Http\Controllers\Web\Notification
 */
class NotificationController extends FrontendBaseController
{
    /**
     * @param NotificationService $notificationService
     */
    public function __construct(
        private NotificationService $notificationService
    ) {
    }

    /**
     * Mark a notification as read and redirect to its dynamic destination.
     *
     * @param  string $uuid
     * @return RedirectResponse
     */
    public function handleRedirect(string $uuid): RedirectResponse
    {
        $notification = Notification::where('uuid', $uuid)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // 1. Mark as read
        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        // 2. Resolve Dynamic Destination via Hybrid Mapping
        $destination = $this->notificationService->resolveUrl($notification->data['extra'] ?? []);

        return redirect($destination);
    }
}
