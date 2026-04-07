<?php declare(strict_types=1);
// database/seeders/NotificationTypeSeeder.php

namespace Database\Seeders;

use App\Models\NotificationType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Class NotificationTypeSeeder
 *
 * Seeds initial notification types for the system.
 */
class NotificationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $types = [
            [
                'code'     => 'WORKSHOP_ALERT',
                'template' => 'New workshop available: {{workshop_title}}',
            ],
        ];

        foreach ($types as $type) {
            NotificationType::updateOrCreate(
                ['code' => $type['code']],
                [
                    'template' => $type['template'],
                ]
            );
        }
    }
}
