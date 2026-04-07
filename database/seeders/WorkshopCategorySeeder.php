<?php

namespace Database\Seeders;

use App\Models\WorkshopCategory;
use Illuminate\Database\Seeder;

class WorkshopCategorySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = [
            'Mindfulness',
            'Stress Management',
            'Nutrition & Wellness',
            'Fitness & Movement',
            'Sleep & Recovery',
            'Personal Growth',
            'Work-Life Balance',
            'Productivity',
        ];

        foreach ($categories as $name) {
            WorkshopCategory::query()->firstOrCreate(
                ['name' => $name],
                ['status' => 'ACTIVE']
            );
        }
    }
}
