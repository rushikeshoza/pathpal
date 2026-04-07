<?php declare(strict_types=1);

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
        if (!Schema::hasTable('workplace_services')) {
            return;
        }

        // Drop the old case-sensitive unique constraint/index if present.
        DB::statement(
            'ALTER TABLE workplace_services ' .
            'DROP CONSTRAINT IF EXISTS workplace_services_workplace_id_title_unique'
        );
        DB::statement('DROP INDEX IF EXISTS workplace_services_workplace_id_title_unique');

        // Enforce case-insensitive uniqueness for active (non-deleted) rows.
        DB::statement(
            'CREATE UNIQUE INDEX IF NOT EXISTS workplace_services_workplace_id_lower_title_unique ' .
            'ON workplace_services (workplace_id, lower(title)) WHERE deleted_at IS NULL'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('workplace_services')) {
            return;
        }

        DB::statement('DROP INDEX IF EXISTS workplace_services_workplace_id_lower_title_unique');
        DB::statement('DROP INDEX IF EXISTS workplace_services_workplace_id_title_unique');
        DB::statement(
            'ALTER TABLE workplace_services ADD CONSTRAINT workplace_services_workplace_id_title_unique ' .
            'UNIQUE (workplace_id, title)'
        );
    }
};
