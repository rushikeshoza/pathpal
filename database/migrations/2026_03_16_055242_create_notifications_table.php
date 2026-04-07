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
        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->default(DB::raw('gen_random_uuid()'))->index();
            $table->bigInteger('user_id');
            $table->smallInteger('notification_type_id');
            $table->bigInteger('actor_id')->nullable();
            $table->jsonb('data')->nullable();
            $table->boolean('is_read')->nullable()->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->nullable()->default(DB::raw("now()"));
            $table->softDeletes();
            $table->unique('uuid', 'uq_notifications_uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
