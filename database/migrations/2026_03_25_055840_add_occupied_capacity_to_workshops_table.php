<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            $table->integer('occupied_capacity')->default(0)->after('max_capacity');
        });

        // Initialize occupied_capacity with current booking counts using a single atomic update
        DB::statement("
            UPDATE workshops w
            SET occupied_capacity = (
                SELECT COUNT(*)
                FROM workshop_bookings wb
                WHERE wb.workshop_id = w.id
                AND wb.status = 'BOOKED'
            )
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            $table->dropColumn('occupied_capacity');
        });
    }
};
