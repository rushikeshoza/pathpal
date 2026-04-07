<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const UTC_TIMEZONE = 'UTC';
    private const WITH_TZ = 'timestamp with time zone';
    private const WITHOUT_TZ = 'timestamp without time zone';

    public function up(): void
    {
        if (! Schema::hasTable('workshops')) {
            return;
        }

        if (Schema::hasColumn('workshops', 'created_at')) {
            $this->alterTimestampColumn('created_at', self::WITHOUT_TZ);
        }

        if (Schema::hasColumn('workshops', 'updated_at')) {
            $this->alterTimestampColumn('updated_at', self::WITHOUT_TZ);
        }

        if (Schema::hasColumn('workshops', 'deleted_at')) {
            $this->alterTimestampColumn('deleted_at', self::WITHOUT_TZ);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('workshops')) {
            return;
        }

        if (Schema::hasColumn('workshops', 'created_at')) {
            $this->alterTimestampColumn('created_at', self::WITH_TZ);
        }

        if (Schema::hasColumn('workshops', 'updated_at')) {
            $this->alterTimestampColumn('updated_at', self::WITH_TZ);
        }

        if (Schema::hasColumn('workshops', 'deleted_at')) {
            $this->alterTimestampColumn('deleted_at', self::WITH_TZ);
        }
    }

    private function alterTimestampColumn(string $column, string $targetType): void
    {
        DB::statement(sprintf(
            "ALTER TABLE workshops ALTER COLUMN %s TYPE %s USING (%s AT TIME ZONE '%s')",
            $column,
            $targetType,
            $column,
            self::UTC_TIMEZONE
        ));
    }
};
