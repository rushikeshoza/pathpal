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
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->string('first_name');
            $table->string('email')->index();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            $table->string('avatar')->nullable();
            $table->string('last_name');
            $table->enum('account_type', ['INDIVIDUAL', 'WORKPLACE_EMPLOYEE', 'ADMIN'])->nullable()->default('INDIVIDUAL');
            $table->bigInteger('workplace_id')->nullable();
            $table->string('stripe_customer_id')->nullable()->unique('uq_users_stripe_customer');
        });
        DB::statement("alter table \"users\" add column \"status\" user_status_enum not null default 'ACTIVE'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
