<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\Facility;
use App\Models\Property;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        $this->call(RoleSeeder::class);
        $this->call(FacilitySeeder::class);

        //Creates admin
        \App\Models\User::factory()->create([
            'username' => 'admin',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role_id' => Role::where('name', 'admin')->first()->id,
        ]);

        \App\Models\CompanyDetail::create([
            'facebook' => 'https://www.facebook.com/PropertyInNepal22',
            'whatsapp' => 'https://whatsapp.com',
            'instagram' => 'https://www.instagram.com/propertyinnepal22/',
            'tiktok' => 'https://www.tiktok.com/@propertyinnepal',
            'linkedin' => 'https://np.linkedin.com/in/property-in-nepal-pvt-ltd-15814b238',
            'website' => 'https://www.propertyinnepal.com.np',
            'youtube' => 'https://www.youtube.com/channel/UCGjujxIZ6Xg27RMcIABD9pg',
            'contact' => '+977 981-8262007',
            'email' => 'propertyinnepal22@gmail.com',
            'address' => 'Lalitpur, Nepal',
            'total_clients' => '1200',
            'slogan' => 'East or west, property in nepal is the best',
        ]);

        \App\Models\AboutPage::create([
            'mission' => '“To enthusiastically serve our clients by providing tenants with homes and workplaces that they can be proud of.” ',
            'vision' => '“To adapt and evolve to continue to offer beyond expectation service and results, through creative thinking, leadership, initiative, respect and passion. ”',
            'description' => 'Our vision is to become the foremost real estate company in Nepal, admired for its expertise, innovation, and customer-centric approach. We aim to contribute significantly to the growth and development of the property sector in the country by providing comprehensive services, fostering long-term relationships, and creating value for our clients, employees, and stakeholders.


                    Residential properties are highly sought after in Nepal, catering to the growing needs of the urban population. Apartments and houses are available in various sizes, ranging from small studio apartments to large multi-story residences.. ',
        ]);

        \App\Models\HomeAbout::create([
            'title' => ' The Leading Marketing Real Estate Agency  ',
            'description' => 'The real estate market in Nepal has witnessed significant growth due to increasing urbanization, infrastructural development, and a surge in demand for residential and commercial properties. Major cities like Kathmandu, Pokhara, and Biratnagar offer a wide range of properties, including apartments, houses, land, and commercial spaces. Residential properties are highly sought after in Nepal, catering to the growing needs of the urban population.',
        ]);

        //        \App\Models\Banner::factory(1)->create();
        //        \App\Models\Blog::factory(100)->create();
        //        \App\Models\Category::factory(10)->create();
        //        \App\Models\Contact::factory(10)->create();

        //        $properties = Property::factory()->count(100)->create();
        //
        //        foreach ($properties as $property) {
        //
        //            $facilities = Facility::factory()
        //                ->count(10)
        //                ->for($property) // Set property_id
        //                ->create();
        //
        //            $property->facilities()->saveMany($facilities);
        //
        //        }
        //        \App\Models\FAQ::factory(10)->create();
        //        \App\Models\Hashtag::factory(10)->create();
        //        \App\Models\PropertyRequest::factory(10)->create();
        //        \App\Models\Testimonial::factory(10)->create();
        //        \App\Models\Achievement::factory(6)->create();

    }
}
