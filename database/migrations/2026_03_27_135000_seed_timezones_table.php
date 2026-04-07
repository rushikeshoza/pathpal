<?php declare(strict_types=1);

use Carbon\CarbonImmutable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('timezones')) {
            return;
        }

        $timezones = [
            'UTC',
            'America/New_York',
            'America/Los_Angeles',
            'Asia/Kolkata',
        ];

        foreach ($timezones as $name) {
            $this->insertIfMissing($name);
        }
    }

    /**
     * Reverse the migrations.
     *
     * Removes only rows that match this migration's exact seed payload so pre-existing
     * timezone reference data is not deleted on rollback.
     */
    public function down(): void
    {
        if (! Schema::hasTable('timezones')) {
            return;
        }

        $names = [
            'UTC',
            'America/New_York',
            'America/Los_Angeles',
            'Asia/Kolkata',
        ];

        foreach ($names as $name) {
            $row = $this->seedAttributes($name);
            DB::table('timezones')
                ->where('name', $row['name'])
                ->where('abbreviation', $row['abbreviation'])
                ->where('offset', $row['offset'])
                ->where('label', $row['label'])
                ->delete();
        }
    }

    /**
     * @param string $name
     * @return array{name: string, abbreviation: string, offset: string, label: string}
     */
    private function seedAttributes(string $name): array
    {
        $reference = CarbonImmutable::create(2026, 1, 15, 12, 0, 0, 'UTC')->setTimezone($name);
        $abbreviation = $reference->format('T');
        $offset = $reference->format('P');

        return [
            'name' => $name,
            'abbreviation' => $abbreviation,
            'offset' => $offset,
            'label' => $name . ' (' . $abbreviation . ' ' . $offset . ')',
        ];
    }

    /**
     * @param string $name
     * @return void
     */
    private function insertIfMissing(string $name): void
    {
        $exists = DB::table('timezones')->where('name', $name)->exists();
        if ($exists) {
            return;
        }

        $row = $this->seedAttributes($name);
        DB::table('timezones')->insert([
            ...$row,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
