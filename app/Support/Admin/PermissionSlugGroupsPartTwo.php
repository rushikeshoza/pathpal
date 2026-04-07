<?php declare(strict_types=1);

// app/Support/Admin/PermissionSlugGroupsPartTwo.php

namespace App\Support\Admin;

/**
 * Admin permission slug groups: workshops, coaches, resources, moderation.
 */
final class PermissionSlugGroupsPartTwo
{
    /**
     * @return array<string, array<string, string>>
     */
    public static function all(): array
    {
        return [
            ...self::workshopAndWorkplaceSlugs(),
            ...self::coachAndAffirmationSlugs(),
            ...self::resourceSlugs(),
            ...self::frontUserModerationSlugs(),
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private static function workshopAndWorkplaceSlugs(): array
    {
        return [
            'workshops' => [
                'list' => 'workshops-list',
                'create' => 'workshops-create',
                'update' => 'workshops-update',
                'cancel' => 'workshops-cancel',
                'delete' => 'workshops-delete',
                'view-bookings' => 'workshops-view-bookings',
                'upload-recording' => 'workshops-upload-recording',
                'toggle-feature' => 'workshops-toggle-feature',
            ],
            'workplaces' => [
                'list' => 'workplaces-list',
                'create' => 'workplaces-create',
                'update' => 'workplaces-update',
                'delete' => 'workplaces-delete',
                'assign-subscription' => 'workplaces-assign-subscription',
                'manage-services' => 'workplaces-manage-services',
                'view-employees' => 'workplaces-view-employees',
                'import-employees' => 'workplaces-import-employees',
                'reassign-employees' => 'workplaces-reassign-employees',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private static function coachAndAffirmationSlugs(): array
    {
        return [
            'coaches' => [
                'list' => 'coaches-list',
                'create' => 'coaches-create',
                'update' => 'coaches-update',
                'delete' => 'coaches-delete',
                'view' => 'coaches-view',
            ],
            'affirmations' => [
                'list' => 'affirmations-list',
                'create' => 'affirmations-create',
                'update' => 'affirmations-update',
                'delete' => 'affirmations-delete',
                'view' => 'affirmations-view',
            ],
            'affirmation-slots' => [
                'list' => 'affirmation-slots-list',
                'create' => 'affirmation-slots-create',
                'update' => 'affirmation-slots-update',
                'delete' => 'affirmation-slots-delete',
                'view' => 'affirmation-slots-view',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private static function resourceSlugs(): array
    {
        return [
            'resource-category' => [
                'list' => 'resource-category-list',
                'create' => 'resource-category-create',
                'update' => 'resource-category-update',
                'delete' => 'resource-category-delete',
            ],
            'resource-section' => [
                'list' => 'resource-section-list',
                'create' => 'resource-section-create',
                'update' => 'resource-section-update',
                'delete' => 'resource-section-delete',
            ],
            'resources' => [
                'list' => 'resources-list',
                'create' => 'resources-create',
                'update' => 'resources-update',
                'delete' => 'resources-delete',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private static function frontUserModerationSlugs(): array
    {
        return [
            'front-users' => [
                'list' => 'front-users-list',
                'update' => 'front-users-update',
                'delete' => 'front-users-delete',
                'view' => 'front-users-view',
            ],
            'reported-users' => [
                'list' => 'reported-users-list',
                'view' => 'reported-users-view',
            ],
            'blocked-users' => [
                'list' => 'blocked-users-list',
                'view' => 'blocked-users-view',
            ],
        ];
    }
}
