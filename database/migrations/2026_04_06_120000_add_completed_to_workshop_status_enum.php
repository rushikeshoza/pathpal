<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Add COMPLETED to the workshop_status_enum PostgreSQL type.
     */
    public function up(): void
    {
        DB::statement("ALTER TYPE workshop_status_enum ADD VALUE IF NOT EXISTS 'COMPLETED'");
    }

    public function down(): void
    {
        // PostgreSQL does not support removing values from an enum type.
        // Intentionally left empty.
    }
};
