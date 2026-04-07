<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid'              => Str::uuid(),
            'first_name'        => fake()->firstName(),
            'last_name'         => fake()->lastName(),
            'email'             => fake()->unique()->safeEmail(),
            'password'          => bcrypt('password'),
            'account_type'      => 'INDIVIDUAL',
            'status'            => 'ACTIVE',
            'email_verified_at' => now(),
        ];
    }
}
