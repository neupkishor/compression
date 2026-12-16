<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\BlogHashtag;
use App\Models\Hashtag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogHashtag>
 */
class BlogHashtagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'blog_id' => Blog::all()->random()->id,
            'hashtag_id' => Hashtag::all()->random()->id,
        ];
    }
}
