<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserPhotoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid'               => Str::uuid(),
            'name'               => fake()->word() . '.png',
            'path'               => fake()->imageUrl(640, 480, 'people'),
            'position'           => 1,
            'is_profile_picture' => false,
        ];
    }
}
