<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\UserPhoto;
use App\Models\UserPreference;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(250)->create()->each(function ($user) {

            // Profile
            UserProfile::factory()->create([
                'user_id' => $user->id,
            ]);

            // Preferences
            UserPreference::factory()->create([
                'user_id' => $user->id,
            ]);

            // Photos (6–9 per user)
            $photoCount = 2;

            for ($i = 1; $i <= $photoCount; $i++) {
                UserPhoto::factory()->create([
                    'user_id'            => $user->id,
                    'position'           => $i,
                    'is_profile_picture' => $i === 1,
                ]);
            }
        });
    }
}
