<?php declare(strict_types=1);

// database/seeders/TransactionFilterSeeder.php
namespace Database\Seeders;

use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TransactionFilterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Tester',
            'email' => 'john.test@example.com'
        ]);

        $evergreen = SubscriptionPlan::where('slug', 'evergreen')->first();
        $workplace = SubscriptionPlan::where('slug', 'workplace')->first();

        // 1. Successful Evergreen Subscription (5 days ago)
        if ($evergreen) {
            $sub = UserSubscription::create([
                'uuid' => Str::uuid(),
                'user_id' => $user->id,
                'plan_id' => $evergreen->id,
                'subscription_plan_id' => $evergreen->id,
                'status' => 'ACTIVE',
            ]);

            Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $user->id,
                'payment_type' => PaymentTypeEnum::SUBSCRIPTION->value,
                'subscription_id' => $sub->id,
                'amount' => 12.00,
                'currency' => 'CAD',
                'status' => PaymentStatusEnum::SUCCESSFUL->value,
                'created_at' => Carbon::now()->subDays(5),
            ]);
        }

        // 2. Failed Workplace Subscription (2 days ago)
        if ($workplace) {
            $subWork = UserSubscription::create([
                'uuid' => Str::uuid(),
                'user_id' => $user->id,
                'plan_id' => $workplace->id,
                'subscription_plan_id' => $workplace->id,
                'status' => 'INACTIVE',
            ]);

            Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $user->id,
                'payment_type' => PaymentTypeEnum::SUBSCRIPTION->value,
                'subscription_id' => $subWork->id,
                'amount' => 200.00,
                'currency' => 'CAD',
                'status' => PaymentStatusEnum::FAILED->value,
                'created_at' => Carbon::now()->subDays(2),
            ]);
        }

        // 3. Pending Workplace Subscription (Today)
        if ($workplace) {
             $subWork2 = UserSubscription::create([
                'uuid' => Str::uuid(),
                'user_id' => $user->id,
                'plan_id' => $workplace->id,
                'subscription_plan_id' => $workplace->id,
                'status' => 'INACTIVE',
            ]);

            Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $user->id,
                'payment_type' => PaymentTypeEnum::SUBSCRIPTION->value,
                'subscription_id' => $subWork2->id,
                'amount' => 200.00,
                'currency' => 'CAD',
                'status' => PaymentStatusEnum::PENDING->value,
                'created_at' => Carbon::now(),
            ]);
        }
    }
}
