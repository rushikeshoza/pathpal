<?php declare(strict_types=1);

// database/seeders/MoodHistorySeeder.php

namespace Database\Seeders;

use App\Enums\MoodEnum;
use App\Enums\UserTypeEnum;
use App\Models\MoodHistory;
use App\Models\User;
use App\Models\Workplace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

final class MoodHistorySeeder extends Seeder
{
    private const DEFAULT_PASSWORD = 'password';

    private const WORKPLACE_NAME = 'Mood Demo Workplace';

    private const TOTAL_USERS = 12;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workplace = Workplace::query()->firstOrCreate(
            ['name' => self::WORKPLACE_NAME],
            [
                'uuid' => (string) Str::uuid(),
                'address' => 'Demo address',
                'subscription_plan' => 'TIER_10',
                'status' => 'ACTIVE',
            ]
        );

        $users = $this->seedWorkplaceUsers($workplace->id);
        $this->seedMoodHistory($users);
    }

    /**
     * @param int $workplaceId
     * @return array<int, User>
     */
    private function seedWorkplaceUsers(int $workplaceId): array
    {
        $users = [];
        foreach ($this->userPayloads(self::TOTAL_USERS) as $p) {
            $users[] = User::query()->firstOrCreate(
                ['email' => $p['email']],
                [
                    'uuid' => (string) Str::uuid(),
                    'first_name' => $p['first_name'],
                    'last_name' => $p['last_name'],
                    'password' => Hash::make(self::DEFAULT_PASSWORD),
                    'account_type' => strtoupper(UserTypeEnum::WORKPLACE->value),
                    'workplace_id' => $workplaceId,
                    'status' => 'ACTIVE',
                    'email_verified_at' => now(),
                ]
            );
        }

        return $users;
    }

    /**
     * @param array<int, User> $users
     * @return void
     */
    private function seedMoodHistory(array $users): void
    {
        foreach ($users as $user) {
            $entries = random_int(2, 3);
            $dates = $this->uniqueRandomDates($entries, 30);

            foreach ($dates as $i => $date) {
                $mood = $this->moodForUserEntry($user->id, $i);

                MoodHistory::query()->updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'mood_date' => $date,
                    ],
                    [
                        'uuid' => (string) Str::uuid(),
                        'mood' => $mood->value,
                        'note' => $this->noteForMood($mood),
                        'created_at' => now()->subDays((int) ($i + 1)),
                    ]
                );
            }
        }
    }

    /**
     * @param int $userId
     * @param int $index
     * @return MoodEnum
     */
    private function moodForUserEntry(int $userId, int $index): MoodEnum
    {
        $moods = MoodEnum::cases();

        $seed = $userId + ($index * 7);

        return $moods[$seed % count($moods)];
    }

    /**
     * @param int $count
     * @return array<int, array{first_name: string, last_name: string, email: string}>
     */
    private function userPayloads(int $count): array
    {
        $firstNames = [
            'Aarav', 'Diya', 'Ishaan', 'Mia', 'Noah', 'Olivia',
            'Liam', 'Emma', 'Ethan', 'Sophia', 'Arjun', 'Ava',
        ];
        $lastNames = [
            'Patel', 'Shah', 'Mehta', 'Kapoor', 'Singh', 'Gupta',
            'Brown', 'Johnson', 'Williams', 'Jones', 'Garcia', 'Miller',
        ];

        $out = [];
        $n = max(10, $count);
        for ($i = 1; $i <= $n; $i++) {
            $first = $firstNames[($i - 1) % count($firstNames)];
            $last = $lastNames[($i - 1) % count($lastNames)];
            $out[] = [
                'first_name' => $first,
                'last_name' => $last . ' ' . $i,
                'email' => 'mood.employee' . $i . '@demo-workplace.test',
            ];
        }

        return $out;
    }

    /**
     * @param int $count
     * @param int $lookbackDays
     * @return array<int, string>
     */
    private function uniqueRandomDates(int $count, int $lookbackDays): array
    {
        $dates = [];
        $maxAttempts = 50;
        $attempts = 0;

        while (count($dates) < $count && $attempts < $maxAttempts) {
            $attempts++;
            $date = now()->subDays(random_int(0, max(1, $lookbackDays)))->toDateString();
            $dates[$date] = true;
        }

        $out = array_keys($dates);
        sort($out);

        return $out;
    }

    /**
     * @param MoodEnum $mood
     * @return string|null
     */
    private function noteForMood(MoodEnum $mood): ?string
    {
        return match ($mood) {
            MoodEnum::VERY_UNHAPPY => 'Feeling overwhelmed today.',
            MoodEnum::UNHAPPY => 'Not my best day.',
            MoodEnum::NEUTRAL => null,
            MoodEnum::HAPPY => 'Had a productive day.',
            MoodEnum::VERY_HAPPY => 'Feeling great and energized!',
        };
    }
}

