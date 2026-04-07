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
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->foreign(['subscription_plan_id'], 'fk_user_subscriptions_plan')->references(['id'])->on('subscription_plans')->onUpdate('no action')->onDelete('restrict');
            $table->foreign(['user_id'], 'user_subscriptions_user_id_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->dropForeign('fk_user_subscriptions_plan');
            $table->dropForeign('user_subscriptions_user_id_fkey');
        });
    }
};
