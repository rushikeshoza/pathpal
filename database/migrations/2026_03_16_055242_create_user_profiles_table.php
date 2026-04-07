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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id')->unique('user_profiles_user_id_key');
            $table->string('mobile_number')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->integer('birth_year')->nullable();
            $table->bigInteger('country_id')->nullable();
            $table->bigInteger('state_id')->nullable();
            $table->bigInteger('city_id')->nullable();
            $table->string('gender', 50)->nullable();
            $table->string('sexuality', 50)->nullable();
            $table->string('ethnicity', 100)->nullable();
            $table->string('religion', 100)->nullable();
            $table->string('hair_color', 50)->nullable();
            $table->string('eye_color', 50)->nullable();
            $table->string('occupation', 150)->nullable();
            $table->string('education_level', 100)->nullable();
            $table->boolean('children')->nullable();
            $table->boolean('pets')->nullable();
            $table->string('bio_headline', 125)->nullable();
            $table->text('bio')->nullable();
            $table->text('morning_motivation')->nullable();
            $table->text('future_plans')->nullable();
            $table->boolean('show_gender')->nullable()->default(true);
            $table->boolean('show_ethnicity')->nullable()->default(true);
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamp('created_at')->nullable()->default(DB::raw("now()"));
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();
            $table->uuid('uuid')->default(DB::raw('gen_random_uuid()'))->unique('uq_user_profiles_uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
