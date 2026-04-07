<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

trait WorkplaceControllerResponseSupport
{
    /**
     * Redirect to index with non-blocking placeholder message.
     *
     * @param string $action
     * @param string $workplaceUuid
     * @return RedirectResponse
     */
    private function redirectActionPlaceholder(string $action, string $workplaceUuid): RedirectResponse
    {
        return $this->redirectBackWithSuccess(
            trans('workplace.messages.action_ready_soon', [
                'action' => trans('workplace.actions.' . $action),
                'workplaceId' => $workplaceUuid,
            ])
        );
    }

    /**
     * Provide user-friendly message for edit/update errors.
     *
     * @param string $status
     * @return string
     */
    private function workplaceEditErrorMessage(string $status): string
    {
        return match ($status) {
            'already_deleted' => trans('workplace.messages.workplace_already_deleted'),
            default => trans('workplace.messages.workplace_not_found'),
        };
    }

    /**
     * Provide user-friendly message for delete errors.
     *
     * @param string $status
     * @return string
     */
    private function workplaceDeleteErrorMessage(string $status): string
    {
        return match ($status) {
            'already_deleted' => trans('workplace.messages.workplace_already_deleted'),
            'not_found' => trans('workplace.messages.workplace_not_found'),
            default => trans('workplace.messages.deletion_failed'),
        };
    }

    /**
     * Map deletion error status to appropriate HTTP code.
     *
     * @param string $status
     * @return int
     */
    private function workplaceDeleteErrorStatusCode(string $status): int
    {
        return match ($status) {
            'already_deleted' => Response::HTTP_CONFLICT,
            'not_found' => Response::HTTP_NOT_FOUND,
            default => Response::HTTP_INTERNAL_SERVER_ERROR,
        };
    }
}
