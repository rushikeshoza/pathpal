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
        Schema::table('workshop_bookings', function (Blueprint $table) {
            $table->foreign(['created_by'], 'workshop_bookings_created_by_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['deleted_by'], 'workshop_bookings_deleted_by_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['updated_by'], 'workshop_bookings_updated_by_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['user_id'], 'workshop_bookings_user_id_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['user_subscription_id'], 'workshop_bookings_user_subscription_id_fkey')->references(['id'])->on('user_subscriptions')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['workshop_id'], 'workshop_bookings_workshop_id_fkey')->references(['id'])->on('workshops')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workshop_bookings', function (Blueprint $table) {
            $table->dropForeign('workshop_bookings_created_by_fkey');
            $table->dropForeign('workshop_bookings_deleted_by_fkey');
            $table->dropForeign('workshop_bookings_updated_by_fkey');
            $table->dropForeign('workshop_bookings_user_id_fkey');
            $table->dropForeign('workshop_bookings_user_subscription_id_fkey');
            $table->dropForeign('workshop_bookings_workshop_id_fkey');
        });
    }
};
