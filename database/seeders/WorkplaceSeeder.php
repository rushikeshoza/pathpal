<?php declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Workplace;
use App\Models\WorkplaceEmployee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkplaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workplaces = [
            [
                'name' => 'Workplace 1',
                'address' => 'Address 1',
                'subscription_plan' => 'TIER_10',
            ],
            [
                'name' => 'Workplace 2',
                'address' => 'Address 2',
                'subscription_plan' => 'TIER_15',
            ],
            [
                'name' => 'Workplace 3',
                'address' => 'Address 3',
                'subscription_plan' => 'TIER_10',
            ],
        ];

        foreach ($workplaces as $workplaceData) {
            $workplace = Workplace::firstOrCreate(
                ['name' => $workplaceData['name']],
                $workplaceData
            );

            // Add some dummy employees for testing email validation
            WorkplaceEmployee::firstOrCreate([
                'workplace_id' => $workplace->id,
                'email' => 'employee1@' . str_replace(' ', '', strtolower($workplaceData['name'])) . '.com',
            ], [
                'uuid' => Str::uuid(),
            ]);

            WorkplaceEmployee::firstOrCreate([
                'workplace_id' => $workplace->id,
                'email' => 'employee2@' . str_replace(' ', '', strtolower($workplaceData['name'])) . '.com',
            ], [
                'uuid' => Str::uuid(),
            ]);
        }
    }
}
