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
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->bigInteger('user_id');
            $table->enum('payment_type', ['SUBSCRIPTION', 'WORKSHOP'])->nullable();
            $table->bigInteger('subscription_id')->nullable();
            $table->bigInteger('workshop_booking_id')->nullable();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->string('stripe_charge_id')->nullable();
            $table->decimal('amount', 10)->nullable();
            $table->string('currency', 10)->nullable()->default('USD');
            $table->timestampTz('created_at')->nullable()->default(DB::raw("now()"));
        });
        DB::statement("alter table \"transactions\" add column \"status\" payment_status_enum not null default 'PENDING'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
