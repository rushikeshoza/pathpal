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
        Schema::create('social_providers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->bigInteger('user_id');
            $table->enum('provider', ['GOOGLE', 'FACEBOOK', 'APPLE'])->index();
            $table->string('provider_id')->index();
            $table->timestamps();

            $table->unique(['provider', 'provider_id'], 'uq_provider_providerid');
            $table->unique(['user_id', 'provider'], 'uq_user_provider');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_providers');
    }
};
