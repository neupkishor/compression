<?php

namespace Database\Factories;

use App\Models\CompanyDetail;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompanyDetail>
 */
class CompanyDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'facebook' => $this->faker->url(),
            'instagram' => $this->faker->url(),
            'tiktok' => $this->faker->url(),
            'whatsapp' => $this->faker->url(),
            'address' => $this->faker->text(),
            'contact' => $this->faker->phoneNumber(),
            'email' => $this->faker->email(),
            'slogan' => $this->faker->sentence(),
            'total_clients' => $this->faker->numberBetween(1000, 3000),
            'user_id' => User::all()->random()->id,
        ];
    }
}
