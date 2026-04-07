<?php declare(strict_types=1);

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
        Schema::table('subscription_plans', function (Blueprint $table): void {
            if (! Schema::hasColumn('subscription_plans', 'created_at')) {
                $table->timestamp('created_at')->nullable()->after('is_active');
            }

            if (! Schema::hasColumn('subscription_plans', 'updated_at')) {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table): void {
            if (Schema::hasColumn('subscription_plans', 'updated_at')) {
                $table->dropColumn('updated_at');
            }

            if (Schema::hasColumn('subscription_plans', 'created_at')) {
                $table->dropColumn('created_at');
            }
        });
    }
};

