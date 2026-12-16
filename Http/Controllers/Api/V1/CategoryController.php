<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\BlogResource;
use App\Http\Resources\CategoryResource;
use App\Models\Blog;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return CategoryResource::collection(
            Category::withCount('blogs')
                ->orderBy('blogs_count', 'desc')
                ->take(5)
                ->get()
        );
    }

    public function filterCategory($category)
    {
        $blogs = Blog::whereHas('categories', function ($query) use ($category) {
            $query->where('slug', $category);
        })->with('hashtags', 'categories', 'user')->paginate(6);

        return BlogResource::collection($blogs);
    }
}
