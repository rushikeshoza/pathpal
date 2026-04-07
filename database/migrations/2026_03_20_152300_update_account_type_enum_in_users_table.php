<?php declare(strict_types=1);

/**
 * database/migrations/2026_03_20_152300_update_account_type_enum_in_users_table.php
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // Drop existing check constraint (standard Laravel/PostgreSQL naming)
        DB::statement('ALTER TABLE "users" DROP CONSTRAINT IF EXISTS users_account_type_check');

        // Update existing data: WORKPLACE_EMPLOYEE -> WORKPLACE
        DB::table('users')
            ->where('account_type', 'WORKPLACE_EMPLOYEE')
            ->update(['account_type' => 'WORKPLACE']);

        // Add new check constraint with the updated enum values
        DB::statement("ALTER TABLE \"users\" ADD CONSTRAINT users_account_type_check CHECK (account_type IN ('INDIVIDUAL', 'WORKPLACE', 'ADMIN'))");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // Drop updated check constraint
        DB::statement('ALTER TABLE "users" DROP CONSTRAINT IF EXISTS users_account_type_check');

        // Change it back to original value in data
        DB::table('users')
            ->where('account_type', 'WORKPLACE')
            ->update(['account_type' => 'WORKPLACE_EMPLOYEE']);

        // Add back the original check constraint
        DB::statement("ALTER TABLE \"users\" ADD CONSTRAINT users_account_type_check CHECK (account_type IN ('INDIVIDUAL', 'WORKPLACE_EMPLOYEE', 'ADMIN'))");
    }
};
