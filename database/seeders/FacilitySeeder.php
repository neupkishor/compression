<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [

            'electricity' => 'Electricity',
            'water supply' => 'Water Supply',
            'telephone' => 'Telephone',
            'internet' => 'Internet',
            'drainage' => 'Drainage',
            'garbage disposal' => 'Garbage Disposal',
            'garden' => 'Garden',
            'earthquake resistance' => 'Earthquake Resistance',
            'solar water' => 'Solar Water',
            'road access' => 'Road Access',
            'build year' => 'Build Year',
        ];

        foreach ($facilities as $facility) {
            Facility::create([
                'name' => $facility,
                'icon' => Str::kebab($facility) . '.svg',
            ]);
        }
    }
}
