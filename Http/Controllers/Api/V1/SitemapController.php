<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Routing\Controller;
use App\Models\Blog;
use App\Models\Property;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $baseUrl = "https://www.propertyinnepal.com.np";
        $urls = [];

        // Blog URLs
        foreach (Blog::all() as $blog) {
            $url = new \stdClass();
            $url->loc = $baseUrl . '/blog/' . $blog->slug;
            $url->lastmod = $blog->updated_at;
            $urls[] = $url;
        }

        // Property URLs
        foreach (Property::all() as $property) {
            $url = new \stdClass();
            $url->loc = $baseUrl . '/property/' . $property->slug;
            $url->lastmod = $property->updated_at;
            $urls[] = $url;
        }

        $xml = view('sitemap', ['urls' => $urls]);
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
