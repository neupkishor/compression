<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PropertyRequest>
 */
class PropertyRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->email(),
            'request_type' => $this->faker->word(),
            'property_type' => $this->faker->word(),
            'urgent' => $this->faker->word(),
            'location' => $this->faker->word(),
            'price' => rand(100000, 9000000),
            'car_parking_space' => rand(0, 4),
            'no_of_bedrooms' => rand(3, 6),
            'property_size' => rand(300, 1000),
            'description' => $this->faker->paragraph(),
        ];
    }
}
