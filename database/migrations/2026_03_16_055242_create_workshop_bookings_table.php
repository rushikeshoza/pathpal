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
        Schema::create('workshop_bookings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->bigInteger('workshop_id');
            $table->bigInteger('user_id');
            $table->bigInteger('user_subscription_id')->nullable();
            $table->enum('booking_type', ['FREE', 'PAID']);
            $table->string('stripe_payment_intent_id')->nullable();
            $table->decimal('amount_paid', 10)->nullable()->default(0);
            $table->timestampTz('booked_at')->nullable()->default(DB::raw("now()"));
            $table->timestampTz('created_at')->nullable()->default(DB::raw("now()"));
            $table->timestampTz('updated_at')->nullable()->default(DB::raw("now()"));
            $table->softDeletesTz();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();

            $table->unique(['workshop_id', 'user_id'], 'workshop_bookings_workshop_id_user_id_key');
        });
        DB::statement("alter table \"workshop_bookings\" add column \"status\" booking_status_enum not null default 'BOOKED'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workshop_bookings');
    }
};
