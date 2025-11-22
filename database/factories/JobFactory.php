<?php

namespace Database\Factories;

use App\Models\Job;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition()
    {
        return [
            'title' => fake()->jobTitle,
            'description' => fake()->paragraphs(3, true), // 3 paragrafy, true oznacza string, false array
            'salary' => fake()->numberBetween(5_000, 150_000),
            'location' => fake()->city,
            'category' => fake()->randomElement(Job::$category),  //Odnosi się do zmiennej statycznej zdefiniowanej w modelu Job.php
            'experience' => fake()->randomElement(Job::$experinece),  //Odnosi się do zmiennej statycznej zdefiniowanej w modelu Job.php
        ];
    }
}
