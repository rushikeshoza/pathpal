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
        if (!Schema::hasTable('workshops') || !Schema::hasTable('timezones')) {
            return;
        }

        Schema::table('workshops', function (Blueprint $table): void {
            if (!Schema::hasColumn('workshops', 'timezone_id')) {
                $table->unsignedBigInteger('timezone_id')->nullable()->after('timezone');
            }
        });

        Schema::table('workshops', function (Blueprint $table): void {
            $table->foreign('timezone_id')
                ->references('id')
                ->on('timezones')
                ->nullOnDelete();
        });

        $this->backfillTimezoneIdFromLegacyTimezone();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('workshops')) {
            return;
        }

        Schema::table('workshops', function (Blueprint $table): void {
            if (Schema::hasColumn('workshops', 'timezone_id')) {
                $table->dropForeign(['timezone_id']);
                $table->dropColumn('timezone_id');
            }
        });
    }

    /**
     * @return void
     */
    private function backfillTimezoneIdFromLegacyTimezone(): void
    {
        $legacyToIana = [
            'UTC' => 'UTC',
            'EST' => 'America/New_York',
            'PST' => 'America/Los_Angeles',
            'IST' => 'Asia/Kolkata',
        ];

        foreach ($legacyToIana as $legacy => $iana) {
            $timezoneId = DB::table('timezones')->where('name', $iana)->value('id');
            if (!is_int($timezoneId) && !is_numeric($timezoneId)) {
                continue;
            }

            DB::table('workshops')
                ->whereNull('timezone_id')
                ->where('timezone', $legacy)
                ->update(['timezone_id' => (int) $timezoneId]);
        }
    }
};

