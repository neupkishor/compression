<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AboutPage>
 */
class AboutPageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mission' => $this->faker->sentence(),
            'vision' => $this->faker->sentence(),
            'description' => $this->faker->paragraphs(4),
            'user_id' => User::all()->random()->id,

        ];
    }
}
