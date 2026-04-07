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
        Schema::create('user_affirmations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->bigInteger('user_id');
            $table->bigInteger('slot_id');
            $table->enum('calendar_type', ['GOOGLE', 'OUTLOOK'])->nullable();
            $table->boolean('reminder_enabled')->nullable()->default(true);
            $table->timestampTz('selected_at')->nullable()->default(DB::raw("now()"));

            $table->unique(['user_id', 'slot_id'], 'user_affirmations_user_id_slot_id_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_affirmations');
    }
};
