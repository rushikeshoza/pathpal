<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement(<<<'SQL'
            DO $$
            BEGIN
                IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'compliance_status_enum') THEN
                    CREATE TYPE compliance_status_enum AS ENUM ('KYC_PENDING', 'KYC_DONE', 'ON_BOARD_STEP_1', 'ON_BOARD_STEP_2', 'ON_BOARD_STEP_3', 'ON_BOARD_STEP_4');
                END IF;
            END$$;
            SQL
        );

        DB::statement("alter table \"users\" add column \"compliance_status\" compliance_status_enum not null default 'KYC_PENDING'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('compliance_status');
        });
        
        DB::statement("DROP TYPE IF EXISTS compliance_status_enum");
    }
};
