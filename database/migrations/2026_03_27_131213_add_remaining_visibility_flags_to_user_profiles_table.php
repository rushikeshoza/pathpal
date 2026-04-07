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
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->boolean('show_hair_color')->default(true)->after('hair_color');
            $table->boolean('show_eye_color')->default(true)->after('eye_color');
            $table->boolean('show_spoken_languages')->default(true)->after('spoken_languages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn(['show_hair_color', 'show_eye_color', 'show_spoken_languages']);
        });
    }
};
