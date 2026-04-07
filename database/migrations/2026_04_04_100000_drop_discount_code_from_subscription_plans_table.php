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
        if (! Schema::hasColumn('subscription_plans', 'discount_code')) {
            return;
        }

        Schema::table('subscription_plans', function (Blueprint $table): void {
            $table->dropColumn('discount_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('subscription_plans', 'discount_code')) {
            return;
        }

        Schema::table('subscription_plans', function (Blueprint $table): void {
            $table->string('discount_code')->nullable()->after('stripe_product_id');
        });
    }
};
