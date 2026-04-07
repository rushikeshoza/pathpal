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
        Schema::table('affirmation_slots', function (Blueprint $table) {
            $table->foreign(['affirmation_id'], 'affirmation_slots_affirmation_id_fkey')->references(['id'])->on('affirmations')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affirmation_slots', function (Blueprint $table) {
            $table->dropForeign('affirmation_slots_affirmation_id_fkey');
        });
    }
};
