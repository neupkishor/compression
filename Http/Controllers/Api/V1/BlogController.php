<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\BlogResource;
use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BlogController extends Controller
{
    /**
     * @return AnonymousResourceCollection
     */
    public function index()
    {
        $blogs = Blog::query()
            ->select(['id', 'user_id', 'slug', 'title', 'views', 'created_at'])
            ->published()
            ->with([
                'user',
                'media',
            ])
            ->latest()
            ->paginate(6);

        return BlogResource::collection($blogs);
    }

    public function blogForHome()
    {
        $blogs = Blog::query()
            ->select(['id', 'user_id', 'slug', 'title', 'views', 'created_at'])
            ->published()
            ->with(['media', 'user'])
            ->latest()
            ->take(3)
            ->get();

        return BlogResource::collection($blogs);
    }

    /**
     * @return BlogResource|JsonResponse
     */
    public function blog($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->published()
            ->with(['categories', 'media', 'hashtags', 'user'])->first();
        if (! $blog) {
            return response()->json(['message' => 'Blog Not Found'], 200);
        }

        return new BlogResource($blog);
    }

    /**
     * @return AnonymousResourceCollection
     */
    public function recentBlogs()
    {
        $blogs = Blog::query()->with([
            'user',
            'categories',
            'media',
            'hashtags',
        ])
            ->published()
            ->latest()->take(3)->get();

        return BlogResource::collection($blogs);
    }

    public function popularBlogs()
    {
        $popularBlogs = Blog::withCount('views')
            ->published()
            ->orderByDesc('views')
            ->take(5)
            ->get();

        return BlogResource::collection($popularBlogs);
    }

    public function incrementView(Request $request)
    {
        $blog = Blog::find($request->id);
        if ($blog->first()) {
            $blog->increment('views');

            return new BlogResource($blog);
        }

        return response()->json(['message' => 'Blog Not Found'], 200);
    }

    public function incrementLike(Request $request)
    {
        $blog = Blog::find($request->id);
        if ($blog->first()) {
            $blog->increment('likes');

            return new BlogResource($blog);
        }

        return response()->json(['message' => 'Blog Not Foud'], 200);
    }
}
