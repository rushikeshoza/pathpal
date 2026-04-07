<?php

namespace Database\Seeders;

use App\Enums\DatabaseWorkshopBookingStatusEnum;
use App\Models\Coach;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopBooking;
use App\Models\WorkshopReview;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class WorkshopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake();
        $hasRecordingColumn = Schema::hasColumn('workshops', 'recording_uploaded_at');

        $coachIds = Coach::query()->pluck('id')->all();
        if (empty($coachIds)) {
            $coachIds = $this->seedCoaches(6);
        }

        $userIds = User::query()->pluck('id')->all();
        if (count($userIds) < 30) {
            $needed = 30 - count($userIds);
            $this->seedUsers($needed);
            $userIds = User::query()->pluck('id')->all();
        }

        $workshops = [];
        $now = Carbon::now();

        $workshops = array_merge(
            $workshops,
            $this->buildWorkshops($faker, $coachIds, $now, 8, 'upcoming', $hasRecordingColumn),
            $this->buildWorkshops($faker, $coachIds, $now, 6, 'past', $hasRecordingColumn),
            $this->buildWorkshops($faker, $coachIds, $now, 6, 'archived', $hasRecordingColumn)
        );

        foreach ($workshops as $workshopData) {
            $workshop = Workshop::create($workshopData);
            $this->seedBookings($faker, $workshop, $userIds);
            $this->seedReviews($faker, $workshop, $userIds);
        }

        Workshop::query()->where('is_featured', true)->update(['is_featured' => false]);
        Workshop::query()->inRandomOrder()->limit(1)->update(['is_featured' => true]);
    }

    private function seedCoaches(int $count): array
    {
        $faker = fake();
        $ids = [];

        for ($i = 0; $i < $count; $i++) {
            $coach = Coach::create([
                'coach_name' => $faker->firstName(),
                'bio' => $faker->sentence(12),
                'average_rating' => $faker->randomFloat(1, 3.5, 5.0),
                'is_active' => true,
                'status' => 'ACTIVE',
            ]);
            $ids[] = $coach->id;
        }

        return $ids;
    }

    private function seedUsers(int $count): void
    {
        $faker = fake();

        for ($i = 0; $i < $count; $i++) {
            User::create([
                'first_name' => $faker->firstName(),
                'last_name' => $faker->lastName(),
                'email' => $faker->unique()->safeEmail(),
                'password' => Hash::make('User@123'),
                'status' => 'ACTIVE',
            ]);
        }
    }

    private function buildWorkshops($faker, array $coachIds, Carbon $now, int $count, string $type, bool $hasRecordingColumn): array
    {
        $records = [];

        for ($i = 0; $i < $count; $i++) {
            $start = $type === 'upcoming'
                ? $now->copy()->addDays(2 + $i)->setTime(9 + ($i % 5), 0)
                : $now->copy()->subDays(3 + $i)->setTime(10 + ($i % 4), 30);

            $end = $start->copy()->addHours(2);
            $capacity = $faker->numberBetween(8, 30);

            $record = [
                'title' => $faker->sentence(3),
                'description' => $faker->sentence(12),
                'category_id' => 1,
                'coach_id' => $faker->randomElement($coachIds),
                'workshop_fee' => $faker->randomFloat(2, 0, 99),
                'start_time' => $start,
                'end_time' => $end,
                'max_capacity' => $capacity,
                'zoom_meeting_id' => (string) $faker->numberBetween(1000000000, 9999999999),
                'zoom_join_url' => $faker->url(),
                'zoom_host_url' => $faker->url(),
                'zoom_password' => $faker->lexify('??????'),
                'is_featured' => false,
                'status' => 'PUBLISHED',
                'available_slots' => $capacity,
            ];

            if ($type === 'archived' && $hasRecordingColumn) {
                $record['recording_uploaded_at'] = $end->copy()->addHours(1);
            }

            $records[] = $record;
        }

        return $records;
    }

    private function seedBookings($faker, Workshop $workshop, array $userIds): void
    {
        $max = $workshop->max_capacity ?? 0;
        if ($max <= 0) {
            return;
        }

        $forceFull = $faker->boolean(25);
        $limit = min($max, 12);
        $count = $forceFull ? $max : $faker->numberBetween(0, $limit);
        $count = min($count, count($userIds));
        if ($count === 0) {
            return;
        }

        $selectedUsers = collect($userIds)->shuffle()->take($count)->all();

        foreach ($selectedUsers as $userId) {
            WorkshopBooking::create([
                'workshop_id' => $workshop->id,
                'user_id' => $userId,
                'user_subscription_id' => null,
                'booking_type' => $faker->randomElement(['FREE', 'PAID']),
                'stripe_payment_intent_id' => null,
                'amount_paid' => 0,
                'booked_at' => $workshop->start_time?->copy()->subDays(1) ?? Carbon::now(),
                'status' => DatabaseWorkshopBookingStatusEnum::BOOKED->value,
            ]);
        }
    }

    private function seedReviews($faker, Workshop $workshop, array $userIds): void
    {
        if (! $workshop->end_time || $workshop->end_time->isFuture()) {
            return;
        }

        $count = $faker->numberBetween(0, 3);
        if ($count === 0) {
            return;
        }

        $selectedUsers = collect($userIds)->shuffle()->take($count)->all();

        foreach ($selectedUsers as $userId) {
            WorkshopReview::create([
                'workshop_id' => $workshop->id,
                'user_id' => $userId,
                'enjoyed' => $faker->boolean(80),
                'coach_rating' => $faker->numberBetween(3, 5),
                'stream_quality' => $faker->numberBetween(3, 5),
                'created_at' => $workshop->end_time->copy()->addHours(1),
            ]);
        }
    }
}
