<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $code = 'PIN'.$this->faker->unique()->numberBetween(10000, 99999);
        $type = $this->faker->randomElement(['house', 'apartment', 'land']);
        $for = $this->faker->randomElement(['sale', 'rent']);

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

        return [
            'code' => $code,
            'for' => $for,
            'type' => $type,
            'name' => $this->faker->sentence(),
            'slug' => $this->faker->slug,
            'location' => $this->faker->name().', '.$this->faker->name(),
            'views' => rand(20, 8000),
            'description' => $this->faker->paragraph(),
            'video_link' => $this->faker->url(),
            'user_id' => User::all()->random()->id,
            'is_featured' => $this->faker->boolean(),
            'is_premium' => $this->faker->boolean(),
            'area' => $this->faker->randomElement([
                function () use ($type) {
                    if ($type == 'house' || $type == 'land') {
                        return rand(20, 8000).' '.$this->faker->randomElement(['anna', 'ropani']);
                    } elseif ($type == 'apartment') {
                        return rand(20, 8000).' Sq. Feet';
                    }
                },
            ]),
            'price' => $this->faker->randomElement([
                function () use ($for) {
                    if ($for == 'sale') {
                        return rand(2000000, 80000000);
                    } elseif ($for == 'rent') {
                        return rand(50000, 180000);
                    }
                },
            ]),
            'features' => [
                [
                    'key' => 'road access',
                    'value' => strval(rand(5, 16)).' feet',
                    'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
                ],
                [
                    'key' => 'facing',
                    'value' => $this->faker->randomElement(['north', 'east', 'south', 'west', 'north-east', 'north-west', 'south-east', 'south-west']),
                    'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
                ],
                [
                    'key' => 'bedroom',
                    'value' => $type == 'land' ? null : strval(rand(1, 5)),
                    'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
                ],
                [
                    'key' => 'parking',
                    'value' => $type == 'land' ? null : strval(rand(1, 5)),
                    'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
                ],
                [
                    'key' => 'bathroom',
                    'value' => $type == 'land' ? null : strval(rand(1, 5)),
                    'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
                ],
                [
                    'key' => 'kitchen',
                    'value' => $type == 'land' ? null : strval(rand(1, 5)),
                    'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
                ],
                [
                    'key' => 'living room',
                    'value' => $type == 'land' ? null : strval(rand(1, 5)),
                    'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
                ],
                [
                    'key' => 'Furnishing status',
                    'value' => $type == 'land' ? null : $this->faker->randomElement(['furnished', 'semi-furnished', 'un-furnished']),
                    'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
                ],
                [
                    'key' => 'floor',
                    'value' => $type == 'land' ? null : $this->faker->randomElement(['2', '3', '3.5', '4', '5']),
                    'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
                ],

            ],

        ];
    }
}
