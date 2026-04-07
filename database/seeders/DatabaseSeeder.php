<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeders should not depend on external cache services like Redis.
        config(['laravel-model-caching.enabled' => false]);

        $this->call(
            [
                LocationSeeder::class,
                TimezoneSeeder::class,
                AdminUserSeeder::class,
                RolePermissionsSeeder::class,
                EmailTemplateSeeder::class,
                ResourceVideoSeeder::class,
                AffirmationSeeder::class,
                WorkplaceSeeder::class,
                SubscriptionPlanSeeder::class,
                MoodHistorySeeder::class,
            ]
        );
    }
}
