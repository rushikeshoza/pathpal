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
            $table->foreign(['city_id'], 'user_profiles_city_id_fkey')->references(['id'])->on('cities')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['country_id'], 'user_profiles_country_id_fkey')->references(['id'])->on('countries')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['created_by'], 'user_profiles_created_by_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['deleted_by'], 'user_profiles_deleted_by_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['state_id'], 'user_profiles_state_id_fkey')->references(['id'])->on('states')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['updated_by'], 'user_profiles_updated_by_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['user_id'], 'user_profiles_user_id_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropForeign('user_profiles_city_id_fkey');
            $table->dropForeign('user_profiles_country_id_fkey');
            $table->dropForeign('user_profiles_created_by_fkey');
            $table->dropForeign('user_profiles_deleted_by_fkey');
            $table->dropForeign('user_profiles_state_id_fkey');
            $table->dropForeign('user_profiles_updated_by_fkey');
            $table->dropForeign('user_profiles_user_id_fkey');
        });
    }
};
