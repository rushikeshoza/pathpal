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
        Schema::table('notifications', function (Blueprint $table) {
            $table->foreign(['actor_id'], 'notifications_actor_id_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['notification_type_id'], 'notifications_notification_type_id_fkey')->references(['id'])->on('notification_types')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'], 'notifications_user_id_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign('notifications_actor_id_fkey');
            $table->dropForeign('notifications_notification_type_id_fkey');
            $table->dropForeign('notifications_user_id_fkey');
        });
    }
};
