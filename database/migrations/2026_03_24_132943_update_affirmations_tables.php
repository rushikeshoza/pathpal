<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('affirmations', function (Blueprint $table) {
            $table->string('timezone', 100)->nullable();
        });

        Schema::table('affirmation_slots', function (Blueprint $table) {
            $table->string('zoom_meeting_id')->nullable()->index();
            $table->text('zoom_host_url')->nullable();
            $table->string('zoom_password', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affirmations', function (Blueprint $table) {
            $table->dropColumn('timezone');
        });

        Schema::table('affirmation_slots', function (Blueprint $table) {
            $table->dropColumn([
                'zoom_meeting_id',
                'zoom_host_url',
                'zoom_password'
            ]);    
        });
    }
};



