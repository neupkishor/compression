<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Achievement>
 */
class AchievementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $heroIcons = [
            'academic-cap',
            'adjustments',
            'annotation',
            'archive',
            'arrow-circle-down',
            'arrow-circle-left',
            'arrow-circle-right',
            'arrow-circle-up',
            'arrow-down',
            'arrow-left',
            'arrow-narrow-down',
            'arrow-narrow-left',
            'arrow-narrow-right',
            'arrow-narrow-up',
            'arrow-right',
            'arrow-sm-down',
            'arrow-sm-left',
            'arrow-sm-right',
            'arrow-sm-up',
            'arrow-up',
        ];
        $names = [
            'Houses Sold',
            'Apartment Sold',
            'Land Sold',
            'Apartment Rent',
            'Office Space',
            'Flat Sold',
        ];

        return [
            'title' => $this->faker->randomElement($names),
            'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
            'count' => rand(100, 5000),
            'user_id' => User::all()->random()->id,

        ];
    }
}
