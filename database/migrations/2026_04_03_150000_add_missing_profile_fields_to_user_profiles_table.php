<?php declare(strict_types=1);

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
        Schema::table('user_profiles', function (Blueprint $table): void {
            if (!Schema::hasColumn('user_profiles', 'spoken_languages')) {
                $table->json('spoken_languages')->nullable()->after('education_level');
            }

            if (!Schema::hasColumn('user_profiles', 'show_spoken_languages')) {
                $table->boolean('show_spoken_languages')->default(true)->after('spoken_languages');
            }

            if (!Schema::hasColumn('user_profiles', 'show_location')) {
                $table->boolean('show_location')->default(true)->after('city_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table): void {
            if (Schema::hasColumn('user_profiles', 'spoken_languages')) {
                $table->dropColumn('spoken_languages');
            }

            if (Schema::hasColumn('user_profiles', 'show_spoken_languages')) {
                $table->dropColumn('show_spoken_languages');
            }

            if (Schema::hasColumn('user_profiles', 'show_location')) {
                $table->dropColumn('show_location');
            }
        });
    }
};

