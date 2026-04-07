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
        DB::statement('ALTER TABLE email_template DROP CONSTRAINT IF EXISTS email_template_email_type_check');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No easy way to restore the exact constraint without knowing the previous enum values
        // but since it's a dev environment and we're moving towards string, it's fine.
    }
};
