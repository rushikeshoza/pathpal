<?php declare(strict_types=1);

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
        Schema::table('workplace_employees', function (Blueprint $table): void {
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });

        // Backfill mapping using workplace_id + email.
        DB::statement(
            "UPDATE workplace_employees we
            SET user_id = u.id
            FROM users u
            WHERE we.user_id IS NULL
              AND u.deleted_at IS NULL
              AND we.workplace_id = u.workplace_id
              AND we.email = u.email"
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workplace_employees', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};

