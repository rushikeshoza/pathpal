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
        Schema::table('affirmations', function (Blueprint $table) {
            $table->foreign(['coach_id'], 'affirmations_coach_id_fkey')->references(['id'])->on('coaches')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affirmations', function (Blueprint $table) {
            $table->dropForeign('affirmations_coach_id_fkey');
        });
    }
};
