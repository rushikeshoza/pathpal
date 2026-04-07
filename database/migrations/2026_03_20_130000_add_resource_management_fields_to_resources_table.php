<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE resources DROP CONSTRAINT resources_resource_type_check");

        DB::statement("
            ALTER TABLE resources 
            ADD CONSTRAINT resources_resource_type_check 
            CHECK (resource_type IN ('PDF', 'AUDIO', 'WORKSHOP', 'CONTENT'))
        ");

        Schema::table('resources', function (Blueprint $table) {
            $table->string('slug')->nullable()->change();
            $table->string('display_image_path', 500);
            $table->foreignId('resource_video_id')->nullable()->constrained('resource_videos')->nullOnDelete();
            $table->foreignId('workshop_id')->nullable()->constrained('workshops')->nullOnDelete();
        });
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE resources DROP CONSTRAINT resources_resource_type_check");

        DB::statement("
            ALTER TABLE resources 
            ADD CONSTRAINT resources_resource_type_check 
            CHECK (resource_type IN ('PDF', 'AUDIO', 'VIDEO'))
        ");

        Schema::table('resources', function (Blueprint $table) {
            $table->dropConstrainedForeignId('resource_video_id');
            $table->dropConstrainedForeignId('workshop_id');
            $table->dropColumn('display_image_path');
            $table->string('slug')->nullable(false)->change();
        });
    }
};