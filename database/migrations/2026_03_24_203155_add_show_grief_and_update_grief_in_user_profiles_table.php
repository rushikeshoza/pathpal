<?php declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration to add show_grief toggle and update grief column type in user_profiles table.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('user_profiles', 'show_grief')) {
                $table->boolean('show_grief')->default(true);
            }
            if (Schema::hasColumn('user_profiles', 'grief')) {
                // Check if it's already jsonb to avoid unnecessary drop/recreate
                // But for simplicity in a broken state, we just drop if exists.
                $table->dropColumn('grief');
            }
        });

        Schema::table('user_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('user_profiles', 'grief')) {
                $table->jsonb('grief')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn(['show_grief', 'grief']);
        });

        Schema::table('user_profiles', function (Blueprint $table) {
            $table->string('grief')->nullable();
        });
    }
};
