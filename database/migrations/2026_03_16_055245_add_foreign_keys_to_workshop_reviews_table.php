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
        Schema::table('workshop_reviews', function (Blueprint $table) {
            $table->foreign(['user_id'], 'workshop_reviews_user_id_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['workshop_id'], 'workshop_reviews_workshop_id_fkey')->references(['id'])->on('workshops')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workshop_reviews', function (Blueprint $table) {
            $table->dropForeign('workshop_reviews_user_id_fkey');
            $table->dropForeign('workshop_reviews_workshop_id_fkey');
        });
    }
};
