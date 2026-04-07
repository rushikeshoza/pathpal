<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Seeds one MORNING and one EVENING affirmation. Safe to re-run: skips existing types.
 */
class AffirmationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $definitions = [
            [
                'type' => 'MORNING',
                'title' => 'Morning Affirmation',
            ],
            [
                'type' => 'EVENING',
                'title' => 'Evening Affirmation',
            ],
        ];

        foreach ($definitions as $def) {
            if (DB::table('affirmations')->where('type', $def['type'])->exists()) {
                continue;
            }

            $payload = [
                'uuid' => (string) Str::uuid(),
                'type' => $def['type'],
                'title' => $def['title'],
                'description' => null,
                'background_image' => null,
                'coach_id' => null,
                'is_active' => true,
                'created_at' => now(),
            ];

            if (Schema::hasColumn('affirmations', 'timezone')) {
                $payload['timezone'] = null;
            }

            DB::table('affirmations')->insert($payload);
        }
    }
}
