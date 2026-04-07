<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Migration to add ON_BOARD_COMPLETED to the compliance_status_enum.
 */
return new class extends Migration
{
    /**
     * @var bool Disables transaction for this migration to allow ALTER TYPE ADD VALUE in PostgreSQL.
     */
    public $withinTransaction = false;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TYPE compliance_status_enum ADD VALUE IF NOT EXISTS 'ON_BOARD_COMPLETED' AFTER 'ON_BOARD_STEP_4'");
    }

    /**
     * Reverse the migrations.
     * Note: PostgreSQL does not support direct removal of an enum value.
     */
    public function down(): void
    {
        // Revert any users in Completed state back to Step 4 before attempting to remove the value logic.
        DB::table('users')
            ->where('compliance_status', 'ON_BOARD_COMPLETED')
            ->update(['compliance_status' => 'ON_BOARD_STEP_4']);
            
        // We recreate the type by renaming the old one and creating a new one (Standard PG workaround)
        DB::statement("ALTER TYPE compliance_status_enum RENAME TO compliance_status_enum_old");
        DB::statement("CREATE TYPE compliance_status_enum AS ENUM (
            'KYC_PENDING', 
            'KYC_DONE', 
            'ON_BOARD_STEP_1', 
            'ON_BOARD_STEP_2', 
            'ON_BOARD_STEP_3', 
            'ON_BOARD_STEP_3_1', 
            'ON_BOARD_STEP_4'
        )");
        DB::statement("ALTER TABLE users ALTER COLUMN compliance_status TYPE compliance_status_enum USING compliance_status::text::compliance_status_enum");
        DB::statement("DROP TYPE compliance_status_enum_old");
    }
};
