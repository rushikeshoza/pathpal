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
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->bigInteger('user_id')->unique('user_preferences_user_id_key');
            $table->string('interested_in_gender', 50)->nullable();
            $table->string('relationship_type', 50)->nullable();
            $table->integer('min_age')->nullable();
            $table->integer('max_age')->nullable();
            $table->integer('max_distance_km')->nullable();
            $table->boolean('match_grief')->nullable()->default(true);
            $table->string('ethnicity', 100)->nullable();
            $table->string('religion', 100)->nullable();
            $table->string('education_level', 100)->nullable();
            $table->boolean('children')->nullable();
            $table->boolean('pets')->nullable();
            $table->timestampTz('created_at')->nullable()->default(DB::raw("now()"));
            $table->timestampTz('updated_at')->nullable()->default(DB::raw("now()"));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
