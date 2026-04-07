<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid'               => Str::uuid(),

            'mobile_number'      => fake()->phoneNumber(),
            'date_of_birth'      => fake()->date(),
            'birth_year'         => fake()->numberBetween(1970, 2005),

            'country_id'         => 1,
            'state_id'           => 1,
            'city_id'            => 1,

            'gender'             => fake()->randomElement(['male', 'female']),
            'sexuality'          => fake()->randomElement(['straight', 'gay']),
            'ethnicity'          => fake()->randomElement(['asian', 'white', 'black']),
            'religion'           => fake()->randomElement(['hindu', 'christian', 'muslim']),

            'hair_color'         => fake()->randomElement(['black', 'brown', 'blonde']),
            'eye_color'          => fake()->randomElement(['black', 'brown', 'blue']),

            'occupation'         => fake()->jobTitle(),
            'education_level'    => fake()->randomElement(['bachelor', 'master']),

            'children'           => fake()->boolean(),
            'pets'               => fake()->boolean(),

            'bio_headline'       => fake()->sentence(6),
            'bio'                => fake()->paragraph(),
            'morning_motivation' => fake()->sentence(),
            'future_plans'       => fake()->sentence(),

            'relationship_type'  => fake()->randomElement(['Open to all', 'serious', 'casual']),
            'grief'              => fake()->randomElement(['Loss of faith', 'Loss of parent', 'Loss of spouse']),
            'show_gender'        => true,
            'show_ethnicity'     => true,
        ];
    }
}
