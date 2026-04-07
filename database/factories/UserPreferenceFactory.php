<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserPreferenceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid'                 => Str::uuid(),
            'interested_in_gender' => fake()->randomElement(['male', 'female']),
            'relationship_type'    => fake()->randomElement(['serious', 'casual']),
            'min_age'              => fake()->numberBetween(18, 30),
            'max_age'              => fake()->numberBetween(31, 60),
            'max_distance_km'      => fake()->numberBetween(10, 500),
            'match_grief'          => fake()->boolean(),
            'ethnicity'            => fake()->randomElement(['asian', 'white', 'black']),
            'religion'             => fake()->randomElement(['hindu', 'christian', 'muslim']),
            'education_level'      => fake()->randomElement(['bachelor', 'master']),
            'children'             => fake()->boolean(),
            'pets'                 => fake()->boolean(),
        ];
    }
}
