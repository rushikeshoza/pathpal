<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create Postgres enum types used by migrations if they don't already exist.
        // Assumptions: each enum includes the migration default plus common states.
        DB::statement(<<<'SQL'
DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'active_status_enum') THEN
        CREATE TYPE active_status_enum AS ENUM ('ACTIVE', 'INACTIVE');
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'resource_status_enum') THEN
        CREATE TYPE resource_status_enum AS ENUM ('DRAFT', 'PUBLISHED', 'ARCHIVED');
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'payment_status_enum') THEN
        CREATE TYPE payment_status_enum AS ENUM ('PENDING', 'COMPLETED', 'FAILED', 'REFUNDED');
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'subscription_status_enum') THEN
        CREATE TYPE subscription_status_enum AS ENUM ('ACTIVE', 'INACTIVE', 'CANCELLED', 'EXPIRED');
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'booking_status_enum') THEN
        CREATE TYPE booking_status_enum AS ENUM ('BOOKED', 'CANCELLED', 'ATTENDED', 'NO_SHOW');
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'workshop_status_enum') THEN
        CREATE TYPE workshop_status_enum AS ENUM ('DRAFT', 'PUBLISHED', 'CANCELLED');
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'user_status_enum') THEN
        CREATE TYPE user_status_enum AS ENUM ('ACTIVE', 'INACTIVE', 'SUSPENDED', 'DELETED');
    END IF;
END$$;
SQL
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the enum types if they exist. Note: dropping will fail if any table/column still
        // depends on the type. Rollback dependent migrations/tables first.
        DB::statement("DROP TYPE IF EXISTS active_status_enum");
        DB::statement("DROP TYPE IF EXISTS resource_status_enum");
        DB::statement("DROP TYPE IF EXISTS payment_status_enum");
        DB::statement("DROP TYPE IF EXISTS subscription_status_enum");
        DB::statement("DROP TYPE IF EXISTS booking_status_enum");
        DB::statement("DROP TYPE IF EXISTS workshop_status_enum");
        DB::statement("DROP TYPE IF EXISTS user_status_enum");
    }
};
