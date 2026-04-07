<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('coach_speciality', 'coach_specialities');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('coach_specialities', 'coach_speciality');
    }
};

