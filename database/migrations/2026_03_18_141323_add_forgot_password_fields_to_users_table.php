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
        Schema::table('users', function (Blueprint $table) {
            $table->string('forgot_password_token')->nullable()->after('email_verification_sent_at');
            $table->timestamp('forgot_password_expires_at')->nullable()->after('forgot_password_token');
            $table->timestamp('forgot_password_sent_at')->nullable()->after('forgot_password_expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'forgot_password_token',
                'forgot_password_expires_at',
                'forgot_password_sent_at',
            ]);
        });
    }
};
