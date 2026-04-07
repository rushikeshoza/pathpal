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
        Schema::table('subscription_plans', function (Blueprint $table): void {
            $table->decimal('final_price', 10, 2)->nullable()->after('price');
            $table->string('discount_type', 20)->default('none')->after('final_price');
            $table->decimal('discount_value', 10, 2)->nullable()->after('discount_type');
            $table->string('stripe_coupon_id')->nullable()->after('stripe_price_id');
        });

        foreach (DB::table('subscription_plans')->select(['id', 'price'])->get() as $row) {
            $price = $row->price;
            DB::table('subscription_plans')->where('id', $row->id)->update([
                'final_price' => $price,
                'discount_type' => 'none',
                'discount_value' => null,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table): void {
            $table->dropColumn([
                'final_price',
                'discount_type',
                'discount_value',
                'stripe_coupon_id',
            ]);
        });
    }
};
