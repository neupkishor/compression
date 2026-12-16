<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Facility>
 */
class FacilityFactory extends Factory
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

        return [
            'name' => $this->faker->name(),
            'icon' => 'heroicon-o-'.$this->faker->randomElement($heroIcons),
            'property_id' => Property::all()->random()->id,
        ];
    }
}
