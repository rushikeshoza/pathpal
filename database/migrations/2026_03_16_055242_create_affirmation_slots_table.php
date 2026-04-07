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
        Schema::create('affirmation_slots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->bigInteger('affirmation_id');
            $table->timestampTz('start_time')->nullable();
            $table->timestampTz('end_time')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->enum('slot_type', ['PRE_RECORDED', 'LIVE'])->nullable();
            $table->string('video_url')->nullable();
            $table->string('live_meeting_url')->nullable();
            $table->string('timezone', 100)->nullable();
        });
        DB::statement("alter table \"affirmation_slots\" add column \"status\" active_status_enum not null default 'ACTIVE'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affirmation_slots');
    }
};
