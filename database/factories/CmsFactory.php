<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cms>
 */
class CmsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "title" => $this->faker->sentence(),
            "slug" => $this->faker->slug(),
            "status" => $this->faker->randomElement(['0', '1']),
            "content" => $this->faker->paragraph(),
            "meta_title" => $this->faker->text(10),
            "meta_keywords" => implode(', ', $this->faker->words(5)),
            "meta_description" => $this->faker->sentence(),
        ];
    }
}
