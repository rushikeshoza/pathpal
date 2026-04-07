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
        Schema::create('workshop_reviews', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->bigInteger('workshop_id');
            $table->bigInteger('user_id');
            $table->boolean('enjoyed')->nullable();
            $table->integer('coach_rating')->nullable();
            $table->integer('stream_quality')->nullable();
            $table->timestampTz('created_at')->nullable()->default(DB::raw("now()"));

            $table->unique(['workshop_id', 'user_id'], 'workshop_reviews_workshop_id_user_id_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workshop_reviews');
    }
};
