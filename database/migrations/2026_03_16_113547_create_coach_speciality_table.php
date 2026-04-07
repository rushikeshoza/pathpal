<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coach_speciality', function (Blueprint $table) {

            $table->bigIncrements('id');
            $table->unsignedBigInteger('coach_id');
            $table->unsignedBigInteger('speciality_id');
            $table->unique(['coach_id', 'speciality_id'], 'uq_coach_speciality');
            $table->foreign('coach_id')
                ->references('id')
                ->on('coaches')
                ->cascadeOnDelete();
            $table->foreign('speciality_id')
                ->references('id')
                ->on('specialities')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coach_speciality');
    }
};
