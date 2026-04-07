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
        Schema::create('mood_history', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->bigInteger('user_id');
            $table->enum('mood', ['VERY_UNHAPPY', 'UNHAPPY', 'NEUTRAL', 'HAPPY', 'VERY_HAPPY']);
            $table->integer('mood_score')->nullable()->storedAs('
CASE mood
    WHEN \'VERY_UNHAPPY\'::text THEN 1
    WHEN \'UNHAPPY\'::text THEN 2
    WHEN \'NEUTRAL\'::text THEN 3
    WHEN \'HAPPY\'::text THEN 4
    WHEN \'VERY_HAPPY\'::text THEN 5
    ELSE NULL::integer
END');
            $table->date('mood_date')->default(DB::raw('CURRENT_DATE'));
            $table->text('note')->nullable();
            $table->timestampTz('created_at')->nullable()->default(DB::raw("now()"));

            $table->unique(['user_id', 'mood_date'], 'mood_history_user_id_mood_date_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mood_history');
    }
};
