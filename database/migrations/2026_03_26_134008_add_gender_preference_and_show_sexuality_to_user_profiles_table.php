<?php declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $blueprint) {
            if (!Schema::hasColumn('user_profiles', 'gender_preference')) {
                $blueprint->string('gender_preference', 50)->nullable();
            }
            if (!Schema::hasColumn('user_profiles', 'show_sexuality')) {
                $blueprint->boolean('show_sexuality')->default(true);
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
        Schema::table('user_profiles', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['gender_preference', 'show_sexuality']);
        });
    }
};
