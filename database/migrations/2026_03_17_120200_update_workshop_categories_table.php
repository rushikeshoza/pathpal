<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('workshop_categories', function (Blueprint $table) {
            if (Schema::hasColumn('workshop_categories', 'description')) {
                $table->dropColumn('description');
            }

            if (Schema::hasColumn('workshop_categories', 'is_active')) {
                $table->dropColumn('is_active');
            }

            if (! Schema::hasColumn('workshop_categories', 'deleted_at')) {
                $table->softDeletesTz();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workshop_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('workshop_categories', 'description')) {
                $table->text('description')->nullable();
            }

            if (! Schema::hasColumn('workshop_categories', 'is_active')) {
                $table->boolean('is_active')->nullable()->default(true);
            }

            if (Schema::hasColumn('workshop_categories', 'deleted_at')) {
                $table->dropSoftDeletesTz();
            }
        });
    }
};
