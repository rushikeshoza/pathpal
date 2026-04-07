<?php declare(strict_types=1);

// app/Support/Admin/PermissionSlugGroupsPartOne.php

namespace App\Support\Admin;

/**
 * Admin permission slug groups: users, subscriptions, geo, catalog.
 */
final class PermissionSlugGroupsPartOne
{
    /**
     * @return array<string, array<string, string>>
     */
    public static function all(): array
    {
        return [
            ...self::userManagementAndEnquirySlugs(),
            ...self::subscriptionAndContentSlugs(),
            ...self::geoAndCatalogSlugs(),
            ...self::moodHistorySlugs(),
            ...self::templatesSlugs(),
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private static function userManagementAndEnquirySlugs(): array
    {
        return [
            'admin-users' => [
                'list' => 'admin-users-list',
                'create' => 'admin-users-create',
                'update' => 'admin-users-update',
                'delete' => 'admin-users-delete',
                'view' => 'admin-users-view',
                'change-password' => 'admin-users-change-password',
            ],
            'roles' => [
                'list' => 'roles-list',
                'create' => 'roles-create',
                'update' => 'roles-update',
                'delete' => 'roles-delete',
                'view' => 'roles-view',
            ],
            'enquiries' => [
                'list' => 'enquiries-list',
                'view' => 'enquiries-view',
                'delete' => 'enquiries-delete',
                'change-status' => 'enquiries-change-status',
            ],
            'users' => [
                'list' => 'users-list',
                'create' => 'users-create',
                'update' => 'users-update',
                'delete' => 'users-delete',
                'view' => 'users-view',
                'change-password' => 'users-change-password',
                'change-status' => 'users-change-status',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private static function subscriptionAndContentSlugs(): array
    {
        return [
            'subscriptions' => [
                'list' => 'subscriptions-list',
                'create' => 'subscriptions-create',
                'update' => 'subscriptions-update',
                'delete' => 'subscriptions-delete',
                'view' => 'subscriptions-view',
                'change-status' => 'subscriptions-change-status',
            ],
            'subscription-plans' => [
                'list' => 'subscription-plans-list',
                'update' => 'subscription-plans-update',
            ],
            'cms' => [
                'list' => 'cms-list',
                'view' => 'cms-view',
                'create' => 'cms-create',
                'update' => 'cms-update',
                'delete' => 'cms-delete',
                'change-status' => 'cms-change-status',
            ],
            'reviews' => [
                'list' => 'reviews-list',
                'view' => 'reviews-view',
                'change-status' => 'reviews-change-status',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private static function geoAndCatalogSlugs(): array
    {
        return [
            'countries' => [
                'list' => 'countries-list',
                'create' => 'countries-create',
                'update' => 'countries-update',
                'delete' => 'countries-delete',
                'change-status' => 'countries-change-status',
            ],
            'states' => [
                'list' => 'states-list',
                'create' => 'states-create',
                'update' => 'states-update',
                'delete' => 'states-delete',
                'change-status' => 'states-change-status',
            ],
            'cities' => [
                'list' => 'cities-list',
                'create' => 'cities-create',
                'update' => 'cities-update',
                'delete' => 'cities-delete',
                'change-status' => 'cities-change-status',
            ],
            'audits' => [
                'list' => 'audits-list',
            ],
            'specialities' => [
                'list' => 'specialities-list',
                'create' => 'specialities-create',
                'update' => 'specialities-update',
                'delete' => 'specialities-delete',
                'view' => 'specialities-view',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private static function moodHistorySlugs(): array
    {
        return [
            'mood-history' => [
                'list' => 'mood-history-list',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private static function templatesSlugs(): array
    {
        return [
            'templates' => [
                'list' => 'templates-list',
                'update' => 'templates-update',
            ],
        ];
    }
}
