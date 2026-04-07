<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('resource_media', function (Blueprint $table) {
            $table->foreign(['resource_id'], 'resource_media_resource_id_fkey')->references(['id'])->on('resources')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resource_media', function (Blueprint $table) {
            $table->dropForeign('resource_media_resource_id_fkey');
        });
    }
};
