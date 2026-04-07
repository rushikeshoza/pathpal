<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coaches', function (Blueprint $table) {
            $table->string('coach_name', 200)->nullable()->after('uuid');
        });

        DB::statement("
            update coaches
            set coach_name = trim(coalesce(first_name, '') || ' ' || coalesce(last_name, ''))
            where coach_name is null
        ");

        DB::statement("alter table coaches alter column coach_name set not null");

        Schema::table('coaches', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'email']);
        });
    }

    public function down(): void
    {
        Schema::table('coaches', function (Blueprint $table) {
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 100)->nullable();
            $table->dropColumn('coach_name');
        });
    }
};
