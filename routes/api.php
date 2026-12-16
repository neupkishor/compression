<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\FaqController;
use App\Http\Controllers\Api\V1\BlogController;
use App\Http\Controllers\Api\V1\BannerController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\HashtagController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\PropertyController;
use App\Http\Controllers\Api\V1\AboutPageController;
use App\Http\Controllers\Api\V1\HomeAboutController;
use App\Http\Controllers\Api\V1\AchievementController;
use App\Http\Controllers\Api\V1\TestimonialController;
use App\Http\Controllers\Api\V1\TeamPropertyController;
use App\Http\Controllers\Api\V1\CompanyDetailController;
use App\Http\Controllers\Api\V1\PropertyRequestController;
use App\Http\Controllers\Api\V1\RealtoSearchCheckController;
use App\Http\Controllers\Api\V1\SitemapController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/faqs', FaqController::class);
Route::get('/banners', BannerController::class);
Route::get('/testimonials', TestimonialController::class);
Route::get('/contact-details', CompanyDetailController::class);

Route::post('/request-property', [PropertyRequestController::class, 'store']);
Route::post('/contact', [ContactController::class, 'store']);

//Properties
Route::get('/frontend-featured-properties', [PropertyController::class, 'featuredPropertiesForHomepage']);
Route::get('/frontend-premium-properties', [PropertyController::class, 'premiumPropertiesForHomepage']);
Route::get('/top-listing-properties', [PropertyController::class, 'topListings']);
Route::get('/new-listing-properties', [PropertyController::class, 'newListings']);
Route::get('/sold-properties', [PropertyController::class, 'soldProperties']);
Route::get('/under-construction-properties', [PropertyController::class, 'underConstructionProperties']);

//
Route::get('/home-about', HomeAboutController::class);
Route::get('/about-data', [AboutPageController::class, 'index']);

Route::post('/locations', [PropertyController::class, 'locations']);

Route::get('/filter-properties/{type}/{for}', [PropertyController::class, 'filterProperties']);

Route::get('/property/{slug}', [PropertyController::class, 'singleProperty']);
Route::get('/properties/structured', function (Request $request) {
    $query = \App\Models\Property::query()
        ->with(['user', 'team', 'facilities', 'media']);

    if ($request->filled('id')) {
        $query->where('id', $request->query('id'));
    }

    if ($request->filled('slug')) {
        $query->where('slug', $request->query('slug'));
    }

    if ($request->filled('code')) {
        $query->where('code', $request->query('code'));
    }

    $properties = $query->latest()->get()->map(function ($property) {
        $creator = $property->user;
        $media = $property->getMedia();

        return [
            'id' => $property->id,
            'identity' => [
                'code' => $property->code,
                'slug' => $property->slug,
                'name' => $property->name,
                'reference' => $property->reference,
            ],
            'property' => [
                'type' => $property->type,
                'listing_status' => $property->for,
                'price' => $property->price,
                'currency' => config('app.currency'),
                'area' => $property->area,
                'location' => $property->location,
                'city' => $property->city,
                'description' => $property->description,
                'features' => $property->features,
                'facilities' => $property->facilities->map(fn ($facility) => [
                    'id' => $facility->id,
                    'name' => $facility->name,
                    'icon' => $facility->icon,
                ])->values(),
                'youtube_url' => $property->youtube_link,
                'tiktok_url' => $property->tiktok_link,
                'views' => $property->views,
                'is_featured' => (bool) $property->is_featured,
                'is_premium' => (bool) $property->is_premium,
                'on_calling' => $property->on_calling,
            ],
            'owner' => [
                'name' => $property->owner_name,
                'phone' => $property->phone_number,
            ],
            'audit' => [
                'created_at' => $property->created_at?->toIso8601String(),
                'created_by' => $creator ? [
                    'id' => $creator->id,
                    'name' => $creator->name,
                    'email' => $creator->email,
                    'phone' => $creator->phone ?? null,
                ] : null,
                'updated_at' => $property->updated_at?->toIso8601String(),
                'updated_by' => null,
                'sold_at' => $property->sold_date?->toIso8601String(),
            ],
            'team' => $property->team ? [
                'id' => $property->team->id,
                'name' => $property->team->name,
                'phone' => $property->team->phone,
                'email' => $property->team->mail,
            ] : null,
            'media' => $media->map(fn ($item) => [
                'id' => $item->id,
                'name' => $item->name,
                'file_name' => $item->file_name,
                'mime_type' => $item->mime_type,
                'url' => $item->getUrl(),
                'thumbnail_url' => $item->getUrl('thumb'),
                'collection' => $item->collection_name,
            ])->values(),
            'moderation' => [
                'remarks' => $property->remarks,
                'reported_by' => $property->reported_by,
            ],
        ];
    })->values();

    return response()->json([
        'success' => true,
        'data' => $properties,
        'meta' => [
            'count' => $properties->count(),
            'filters' => $request->only(['id', 'slug', 'code']),
        ],
    ]);
});
Route::post('/similar-property', [PropertyController::class, 'similarProperties']);
Route::get('/property-search/{name}', [PropertyController::class, 'searchForCompare']);
Route::post('/increase-views-property', [PropertyController::class, 'increaseViews']);

//Blogs
Route::get('/blogs', [BlogController::class, 'index']);
Route::get('/blogs-for-home', [BlogController::class, 'blogForHome']);
Route::post('/blog/increment-views/', [BlogController::class, 'incrementView']);
Route::get('/blog-hashtags', [HashtagController::class, 'index']);
Route::get('/blog-categories', [CategoryController::class, 'index']);
Route::post('/increase-likes-blog', [BlogController::class, 'incrementLike']);

//Blogs Filter
Route::get('/blog/{slug}', [BlogController::class, 'blog']);
Route::get('/recent-blogs', [BlogController::class, 'recentBlogs']);

//issue with popular
Route::get('/popular-blogs', [BlogController::class, 'recentBlogs']);

Route::get('/blogs-hashtag/{hashtag}', [HashtagController::class, 'filterHashtag']);
Route::get('/blogs-category/{category}', [CategoryController::class, 'filterCategory']);

//Achievements
Route::get('achievements', AchievementController::class);

Route::post('search', [SearchController::class, 'index']);
Route::get('realto-search-check', RealtoSearchCheckController::class);

Route::get('message-from-ceo', [AboutPageController::class, 'messageFromCeo']);
Route::get('team', [AboutPageController::class, 'team']);
Route::get('latest-youtube-videos', [AboutPageController::class, 'latestYoutubeVideos']);

// Team member properties endpoint
Route::get('/team/{teamId}/properties', [TeamPropertyController::class, 'getPropertiesByTeam']);


// Route::get('/format-price/{price}', function ($price) {
//     return formatPrice($price);
// });

// Route::get('/parse-price/{price}', function ($price) {
//     return parsePrice($price);
// });


Route::get('/sitemap.xml', [SitemapController::class, 'index']);
