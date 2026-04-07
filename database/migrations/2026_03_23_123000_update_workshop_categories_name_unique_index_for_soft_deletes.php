<?php declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement(
            'ALTER TABLE workshop_categories DROP CONSTRAINT IF EXISTS workshop_categories_name_key'
        );
        DB::statement('DROP INDEX IF EXISTS workshop_categories_name_key');
        DB::statement(
            'CREATE UNIQUE INDEX workshop_categories_name_active_unique '
            . 'ON workshop_categories (name) WHERE deleted_at IS NULL'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS workshop_categories_name_active_unique');
        DB::statement(
            'ALTER TABLE workshop_categories ADD CONSTRAINT workshop_categories_name_key UNIQUE (name)'
        );
    }
};
