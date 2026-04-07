<?php declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserSubscription;
use App\Models\Workshop;
use App\Models\WorkshopBooking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::factory()->count(3)->create();

        // 1. Subscription Transaction (PathPal Evergreen - should show)
        $evergreenPlan = SubscriptionPlan::where('name', 'PATHPAL EVERGREEN')->first();
        if ($evergreenPlan) {
            $userSub1 = UserSubscription::create([
                'uuid' => Str::uuid(),
                'user_id' => $users[0]->id,
                'plan_id' => $evergreenPlan->id,
                'subscription_plan_id' => $evergreenPlan->id,
                'status' => 'ACTIVE',
            ]);

            Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $users[0]->id,
                'payment_type' => PaymentTypeEnum::SUBSCRIPTION->value,
                'subscription_id' => $userSub1->id,
                'amount' => 49.99,
                'currency' => 'CAD',
                'status' => PaymentStatusEnum::COMPLETED->value,
                'created_at' => Carbon::now(),
            ]);
        }

        // 2. Subscription Transaction (White Glove - should show)
        $whiteGlovePlan = SubscriptionPlan::where('name', 'WHITE GLOVE')->first();
        if ($whiteGlovePlan) {
            $userSub2 = UserSubscription::create([
                'uuid' => Str::uuid(),
                'user_id' => $users[1]->id,
                'plan_id' => $whiteGlovePlan->id,
                'subscription_plan_id' => $whiteGlovePlan->id,
                'status' => 'ACTIVE',
            ]);

            Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $users[1]->id,
                'payment_type' => PaymentTypeEnum::SUBSCRIPTION->value,
                'subscription_id' => $userSub2->id,
                'amount' => 99.99,
                'currency' => 'CAD',
                'status' => PaymentStatusEnum::COMPLETED->value,
                'created_at' => Carbon::now()->subDay(),
            ]);
        }
        
        // 3. Workshop Transaction (Should show)
        $workshop = Workshop::create([
            'uuid' => Str::uuid(),
            'title' => 'Test Workshop',
            'description' => 'A workshop for testing',
            'workshop_fee' => 20.00,
            'max_capacity' => 10,
            'available_slots' => 9,
            'occupied_capacity' => 1,
            'start_time' => Carbon::now()->addDays(2),
            'end_time' => Carbon::now()->addDays(2)->addHours(1),
            'status' => 'PUBLISHED',
        ]);

        $booking = WorkshopBooking::create([
            'uuid' => Str::uuid(),
            'workshop_id' => $workshop->id,
            'user_id' => $users[2]->id,
            'booking_type' => 'PAID',
            'amount_paid' => 20.00,
            'status' => 'BOOKED',
            'booked_at' => Carbon::now(),
        ]);

        Transaction::create([
            'uuid' => Str::uuid(),
            'user_id' => $users[2]->id,
            'payment_type' => PaymentTypeEnum::WORKSHOP->value,
            'workshop_booking_id' => $booking->id,
            'amount' => 20.00,
            'currency' => 'CAD',
            'status' => PaymentStatusEnum::COMPLETED->value,
            'created_at' => Carbon::now()->subHours(2),
        ]);
        
        // 4. Invalid transaction type (Another plan - should NOT show)
        $otherPlan = SubscriptionPlan::whereNotIn('name', ['PATHPAL EVERGREEN', 'WHITE GLOVE'])->first();
        if ($otherPlan) {
            $userSub3 = UserSubscription::create([
                'uuid' => Str::uuid(),
                'user_id' => $users[0]->id,
                'plan_id' => $otherPlan->id,
                'subscription_plan_id' => $otherPlan->id,
                'status' => 'ACTIVE',
            ]);

            Transaction::create([
                'uuid' => Str::uuid(),
                'user_id' => $users[0]->id,
                'payment_type' => PaymentTypeEnum::SUBSCRIPTION->value,
                'subscription_id' => $userSub3->id,
                'amount' => 19.99,
                'currency' => 'CAD',
                'status' => PaymentStatusEnum::COMPLETED->value,
                'created_at' => Carbon::now()->subMonths(1),
            ]);
        }
    }
}
