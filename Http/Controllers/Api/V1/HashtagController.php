<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\BlogResource;
use App\Http\Resources\HashtagResource;
use App\Models\Blog;
use App\Models\Hashtag;

class HashtagController extends Controller
{
    public function index()
    {

        return HashtagResource::collection(
            Hashtag::withCount('blogs')
                ->orderBy('blogs_count', 'desc')
                ->take(10)
                ->get()
        );

    }

    public function filterHashtag($hashtag)
    {
        $blogs = Blog::whereHas('hashtags', function ($query) use ($hashtag) {
            $query->where('name', $hashtag);
        })->with('hashtags', 'categories', 'user')->paginate(6);

        return BlogResource::collection($blogs);
    }
    //
}
