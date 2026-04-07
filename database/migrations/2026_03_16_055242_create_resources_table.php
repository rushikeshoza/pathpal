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
        Schema::create('resources', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->index();
            $table->string('title');
            $table->string('slug')->unique('resources_slug_key');
            $table->text('description')->nullable();
            $table->bigInteger('category_id');
            $table->bigInteger('section_id');
            $table->enum('resource_type', ['PDF', 'AUDIO', 'VIDEO']);
            $table->boolean('is_featured')->nullable()->default(false);
            $table->boolean('is_published')->nullable()->default(true);
            $table->timestampTz('published_at')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestampTz('created_at')->nullable()->default(DB::raw("now()"));
            $table->timestampTz('updated_at')->nullable()->default(DB::raw("now()"));
            $table->softDeletesTz();
        });
        DB::statement("alter table \"resources\" add column \"status\" resource_status_enum not null default 'DRAFT'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
