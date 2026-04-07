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
        Schema::table('resources', function (Blueprint $table) {
            $table->foreign(['category_id'], 'resources_category_id_fkey')->references(['id'])->on('resource_categories')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['created_by'], 'resources_created_by_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['deleted_by'], 'resources_deleted_by_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['section_id'], 'resources_section_id_fkey')->references(['id'])->on('resource_sections')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['updated_by'], 'resources_updated_by_fkey')->references(['id'])->on('users')->onUpdate('no action')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            $table->dropForeign('resources_category_id_fkey');
            $table->dropForeign('resources_created_by_fkey');
            $table->dropForeign('resources_deleted_by_fkey');
            $table->dropForeign('resources_section_id_fkey');
            $table->dropForeign('resources_updated_by_fkey');
        });
    }
};
