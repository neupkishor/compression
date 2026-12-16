<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => $this->faker->slug,
            'title' => $this->faker->sentence(),
            'body' => $this->faker->paragraph(110),
            'views' => rand(1, 5000),
            'likes' => rand(1, 5000),
            'is_published' => $this->faker->boolean(),
            'is_featured' => $this->faker->boolean(),
            'user_id' => User::all()->random()->id,
        ];
    }
}
