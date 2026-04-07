<?php declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionPlanSeeder extends Seeder
{
    private const PLAN_PATHPAL_EVERGREEN = 'PATHPAL EVERGREEN';
    private const PLAN_WHITE_GLOVE = 'WHITE GLOVE';
    private const PLAN_WORKPLACE = 'WORKPLACE';

    private const SLUG_PATHPAL_EVERGREEN = 'evergreen';
    private const SLUG_WHITE_GLOVE = 'white-glove';
    private const SLUG_WORKPLACE = 'workplace';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => self::PLAN_PATHPAL_EVERGREEN,
                'slug' => self::SLUG_PATHPAL_EVERGREEN,
                'stripe_product_id' => 'prod_UGXgtSQJmU949L',
                'stripe_price_id' => 'price_1TI0bLAffldoAdidOs5VL6Cu',
                'price' => 12.00,
                'final_price' => 12.00,
                'discount_type' => 'none',
                'discount_value' => null,
                'stripe_coupon_id' => null,
                'billing_interval' => 'MONTH',
                'free_workshops' => 1,
                'is_active' => true,
            ],
            [
                'name' => self::PLAN_WHITE_GLOVE,
                'slug' => self::SLUG_WHITE_GLOVE,
                'stripe_product_id' => 'prod_UGXoG6kXbQw9sJ',
                'stripe_price_id' => 'price_1TI0jGAffldoAdidDGUudm41',
                'price' => 15.00,
                'final_price' => 15.00,
                'discount_type' => 'none',
                'discount_value' => null,
                'stripe_coupon_id' => null,
                'billing_interval' => 'MONTH',
                'free_workshops' => 3,
                'is_active' => true,
            ],
            [
                'name' => self::PLAN_WORKPLACE,
                'slug' => self::SLUG_WORKPLACE,
                'stripe_product_id' => 'prod_workplace_001',
                'stripe_price_id' => 'price_workplace_001',
                'price' => 200.00,
                'final_price' => 200.00,
                'discount_type' => 'none',
                'discount_value' => null,
                'stripe_coupon_id' => null,
                'billing_interval' => 'MONTH',
                'free_workshops' => 0,
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            $existing = DB::table('subscription_plans')
                ->where('slug', $plan['slug'])
                ->first();

            if ($existing === null) {
                $existing = DB::table('subscription_plans')
                    ->where('name', $plan['name'])
                    ->first();
            }

            if ($existing !== null) {
                DB::table('subscription_plans')->where('id', $existing->id)->update($plan);
            } else {
                DB::table('subscription_plans')->insert(array_merge($plan, [
                    'uuid' => (string) Str::uuid(),
                ]));
            }
        }
    }
}
