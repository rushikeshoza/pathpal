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
        Schema::table('workshops', function (Blueprint $table) {
            if (Schema::hasColumn('workshops', 'coach_bio')) {
                $table->dropColumn('coach_bio');
            }
            if (Schema::hasColumn('workshops', 'coach_specialities')) {
                $table->dropColumn('coach_specialities');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            if (! Schema::hasColumn('workshops', 'coach_bio')) {
                $table->text('coach_bio')->nullable();
            }
            if (! Schema::hasColumn('workshops', 'coach_specialities')) {
                $table->text('coach_specialities')->nullable();
            }
        });
    }
};
