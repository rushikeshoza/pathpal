<?php declare(strict_types=1);

namespace App\Routing;

/**
 * Route middleware aliases for admin workshop routes (avoid duplicating string literals).
 */
final class WorkshopRouteMiddleware
{
    public const CAN_WORKSHOPS_LIST = 'can:workshops-list';
    public const CAN_WORKSHOPS_CREATE = 'can:workshops-create';
    public const CAN_WORKSHOPS_UPDATE = 'can:workshops-update';
    public const CAN_WORKSHOPS_VIEW_BOOKINGS = 'can:workshops-view-bookings';
    public const CAN_WORKSHOPS_CANCEL = 'can:workshops-cancel';
    public const CAN_WORKSHOPS_TOGGLE_FEATURE = 'can:workshops-toggle-feature';
    public const CAN_WORKSHOPS_DELETE = 'can:workshops-delete';

    /**
     * Gate middleware for recording upload (initiate, complete, direct upload, recording page).
     */
    public const CAN_WORKSHOPS_UPLOAD_RECORDING = 'can:workshops-upload-recording';
}
