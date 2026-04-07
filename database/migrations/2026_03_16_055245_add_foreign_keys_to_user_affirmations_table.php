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
        Schema::table('user_affirmations', function (Blueprint $table) {
            $table->foreign(['slot_id'], 'user_affirmations_slot_id_fkey')->references(['id'])->on('affirmation_slots')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['user_id'], 'user_affirmations_user_id_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_affirmations', function (Blueprint $table) {
            $table->dropForeign('user_affirmations_slot_id_fkey');
            $table->dropForeign('user_affirmations_user_id_fkey');
        });
    }
};
