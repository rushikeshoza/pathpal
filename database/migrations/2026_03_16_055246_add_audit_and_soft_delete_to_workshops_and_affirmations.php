<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Workshops: add created_by, updated_by, deleted_by if missing
        if (! Schema::hasColumn('workshops', 'created_by') || ! Schema::hasColumn('workshops', 'updated_by') || ! Schema::hasColumn('workshops', 'deleted_by') || ! Schema::hasColumn('workshops', 'deleted_at')) {
            Schema::table('workshops', function (Blueprint $table) {
                if (! Schema::hasColumn('workshops', 'created_by')) {
                    $table->bigInteger('created_by')->nullable()->after('available_slots');
                }
                if (! Schema::hasColumn('workshops', 'updated_by')) {
                    $table->bigInteger('updated_by')->nullable()->after('created_by');
                }
                if (! Schema::hasColumn('workshops', 'deleted_by')) {
                    $table->bigInteger('deleted_by')->nullable()->after('updated_by');
                }
                if (! Schema::hasColumn('workshops', 'deleted_at')) {
                    // use timezone-aware soft deletes to match other tables
                    $table->softDeletesTz();
                }
            });
        }

        // Affirmations: add updated_at, created_by, updated_by, deleted_by, and soft deletes if missing
        if (! Schema::hasColumn('affirmations', 'updated_at') || ! Schema::hasColumn('affirmations', 'created_by') || ! Schema::hasColumn('affirmations', 'updated_by') || ! Schema::hasColumn('affirmations', 'deleted_by') || ! Schema::hasColumn('affirmations', 'deleted_at')) {
            Schema::table('affirmations', function (Blueprint $table) {
                if (! Schema::hasColumn('affirmations', 'updated_at')) {
                    $table->timestampTz('updated_at')->nullable()->default(DB::raw('now()'));
                }
                if (! Schema::hasColumn('affirmations', 'created_by')) {
                    $table->bigInteger('created_by')->nullable()->after('is_active');
                }
                if (! Schema::hasColumn('affirmations', 'updated_by')) {
                    $table->bigInteger('updated_by')->nullable()->after('created_by');
                }
                if (! Schema::hasColumn('affirmations', 'deleted_by')) {
                    $table->bigInteger('deleted_by')->nullable()->after('updated_by');
                }
                if (! Schema::hasColumn('affirmations', 'deleted_at')) {
                    $table->softDeletesTz();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Workshops: drop added columns if exist
        if (Schema::hasColumn('workshops', 'created_by') || Schema::hasColumn('workshops', 'updated_by') || Schema::hasColumn('workshops', 'deleted_by') || Schema::hasColumn('workshops', 'deleted_at')) {
            Schema::table('workshops', function (Blueprint $table) {
                if (Schema::hasColumn('workshops', 'deleted_at')) {
                    $table->dropSoftDeletes();
                }
                if (Schema::hasColumn('workshops', 'deleted_by')) {
                    $table->dropColumn('deleted_by');
                }
                if (Schema::hasColumn('workshops', 'updated_by')) {
                    $table->dropColumn('updated_by');
                }
                if (Schema::hasColumn('workshops', 'created_by')) {
                    $table->dropColumn('created_by');
                }
            });
        }

        // Affirmations: drop added columns if exist
        if (Schema::hasColumn('affirmations', 'updated_at') || Schema::hasColumn('affirmations', 'created_by') || Schema::hasColumn('affirmations', 'updated_by') || Schema::hasColumn('affirmations', 'deleted_by') || Schema::hasColumn('affirmations', 'deleted_at')) {
            Schema::table('affirmations', function (Blueprint $table) {
                if (Schema::hasColumn('affirmations', 'deleted_at')) {
                    $table->dropSoftDeletes();
                }
                if (Schema::hasColumn('affirmations', 'deleted_by')) {
                    $table->dropColumn('deleted_by');
                }
                if (Schema::hasColumn('affirmations', 'updated_by')) {
                    $table->dropColumn('updated_by');
                }
                if (Schema::hasColumn('affirmations', 'created_by')) {
                    $table->dropColumn('created_by');
                }
                if (Schema::hasColumn('affirmations', 'updated_at')) {
                    $table->dropColumn('updated_at');
                }
            });
        }
    }
};
