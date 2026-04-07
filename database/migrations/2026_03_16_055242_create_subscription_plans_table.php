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
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->string('name', 50)->unique('subscription_plans_name_key');
            $table->string('stripe_price_id')->nullable()->unique('subscription_plans_stripe_price_id_key');
            $table->decimal('price', 10)->nullable();
            $table->enum('billing_interval', ['MONTH', 'YEAR'])->nullable();
            $table->integer('free_workshops')->nullable()->default(0);
            $table->boolean('is_active')->nullable()->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
