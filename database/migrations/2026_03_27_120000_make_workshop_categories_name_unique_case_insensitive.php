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
        if (!Schema::hasTable('workshop_categories')) {
            return;
        }

        DB::statement(
            'ALTER TABLE workshop_categories DROP CONSTRAINT IF EXISTS workshop_categories_name_key'
        );
        DB::statement('DROP INDEX IF EXISTS workshop_categories_name_key');
        DB::statement('DROP INDEX IF EXISTS workshop_categories_name_active_unique');

        DB::statement(
            'CREATE UNIQUE INDEX IF NOT EXISTS workshop_categories_lower_name_active_unique '
            . 'ON workshop_categories (lower(name)) WHERE deleted_at IS NULL'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('workshop_categories')) {
            return;
        }

        DB::statement('DROP INDEX IF EXISTS workshop_categories_lower_name_active_unique');
        DB::statement('DROP INDEX IF EXISTS workshop_categories_name_active_unique');
        DB::statement(
            'CREATE UNIQUE INDEX IF NOT EXISTS workshop_categories_name_active_unique '
            . 'ON workshop_categories (name) WHERE deleted_at IS NULL'
        );
    }
};

