<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Install pg_trgm extension for GIN text indexing
        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm;');

        // 2. Add GIN indexes for first_name and last_name (ILIKE search)
        DB::statement('CREATE INDEX IF NOT EXISTS users_first_name_gin_idx ON users USING gin (first_name gin_trgm_ops);');
        DB::statement('CREATE INDEX IF NOT EXISTS users_last_name_gin_idx ON users USING gin (last_name gin_trgm_ops);');

        // 3. User Profiles Indexes
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->index('gender');
            $table->index('birth_year');
            $table->index('grief');
            $table->index('children');
            $table->index('pets');
        });

        // 4. User Preferences Indexes
        Schema::table('user_preferences', function (Blueprint $table) {
            $table->index('relationship_type');
        });

        // 5. Social Graph Composite Indexes
        Schema::table('user_likes', function (Blueprint $table) {
            $table->index(['sender', 'receiver']);
            $table->index(['receiver', 'sender']);
        });

        Schema::table('user_connections', function (Blueprint $table) {
            $table->index(['user_one', 'user_two']);
            $table->index(['user_two', 'user_one']);
        });

        Schema::table('user_hidden_profiles', function (Blueprint $table) {
            $table->index(['user_id', 'hidden_user_id']);
            $table->index(['hidden_user_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_hidden_profiles', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'hidden_user_id']);
            $table->dropIndex(['hidden_user_id', 'user_id']);
        });

        Schema::table('user_connections', function (Blueprint $table) {
            $table->dropIndex(['user_one', 'user_two']);
            $table->dropIndex(['user_two', 'user_one']);
        });

        Schema::table('user_likes', function (Blueprint $table) {
            $table->dropIndex(['sender', 'receiver']);
            $table->dropIndex(['receiver', 'sender']);
        });

        Schema::table('user_preferences', function (Blueprint $table) {
            $table->dropIndex(['relationship_type']);
        });

        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropIndex(['gender']);
            $table->dropIndex(['birth_year']);
            $table->dropIndex(['grief']);
            $table->dropIndex(['children']);
            $table->dropIndex(['pets']);
        });

        DB::statement('DROP INDEX IF EXISTS users_last_name_gin_idx;');
        DB::statement('DROP INDEX IF EXISTS users_first_name_gin_idx;');
        // Extension omitted from rollback as it might be used elsewhere
    }
};
