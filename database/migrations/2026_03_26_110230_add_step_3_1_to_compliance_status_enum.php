<?php

use Illuminate\Database\Migrations\Migration;

use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var bool Disables transaction for this migration to allow ALTER TYPE ADD VALUE.
     */
    public $withinTransaction = false;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TYPE compliance_status_enum ADD VALUE IF NOT EXISTS 'ON_BOARD_STEP_3_1' AFTER 'ON_BOARD_STEP_3'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert any users in Step 3.1 back to Step 3 before removing the enum value.
        DB::table('users')
            ->where('compliance_status', 'ON_BOARD_STEP_3_1')
            ->update(['compliance_status' => 'ON_BOARD_STEP_3']);

        // PostgreSQL doesn't support direct removal of enum values. 
        // We recreate the type by renaming the old one and creating a new one.
        DB::statement("ALTER TYPE compliance_status_enum RENAME TO compliance_status_enum_old");
        DB::statement("CREATE TYPE compliance_status_enum AS ENUM ('KYC_PENDING', 'KYC_DONE', 'ON_BOARD_STEP_1', 'ON_BOARD_STEP_2', 'ON_BOARD_STEP_3', 'ON_BOARD_STEP_4')");
        DB::statement("ALTER TABLE users ALTER COLUMN compliance_status TYPE compliance_status_enum USING compliance_status::text::compliance_status_enum");
        DB::statement("DROP TYPE compliance_status_enum_old");
    }
};
