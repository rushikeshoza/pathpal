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
            if (! Schema::hasColumn('workshops', 'timezone')) {
                $table->string('timezone', 50)->nullable()->after('end_time');
            }
            if (! Schema::hasColumn('workshops', 'duration_minutes')) {
                $table->integer('duration_minutes')->nullable()->after('timezone');
            }
            if (! Schema::hasColumn('workshops', 'workshop_image_path')) {
                $table->string('workshop_image_path')->nullable()->after('duration_minutes');
            }
            if (! Schema::hasColumn('workshops', 'pre_recorded_video_path')) {
                $table->string('pre_recorded_video_path')->nullable()->after('workshop_image_path');
            }
            if (! Schema::hasColumn('workshops', 'coach_bio')) {
                $table->text('coach_bio')->nullable()->after('pre_recorded_video_path');
            }
            if (! Schema::hasColumn('workshops', 'coach_specialities')) {
                $table->text('coach_specialities')->nullable()->after('coach_bio');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            if (Schema::hasColumn('workshops', 'coach_specialities')) {
                $table->dropColumn('coach_specialities');
            }
            if (Schema::hasColumn('workshops', 'coach_bio')) {
                $table->dropColumn('coach_bio');
            }
            if (Schema::hasColumn('workshops', 'pre_recorded_video_path')) {
                $table->dropColumn('pre_recorded_video_path');
            }
            if (Schema::hasColumn('workshops', 'workshop_image_path')) {
                $table->dropColumn('workshop_image_path');
            }
            if (Schema::hasColumn('workshops', 'duration_minutes')) {
                $table->dropColumn('duration_minutes');
            }
            if (Schema::hasColumn('workshops', 'timezone')) {
                $table->dropColumn('timezone');
            }
        });
    }
};
