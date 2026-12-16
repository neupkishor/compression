<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\HomeAboutResource;
use App\Models\HomeAbout;

class HomeAboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __invoke()
    {
        $home = HomeAbout::first();
        if (! $home) {
            return response()->json([
                'message' => 'Not Found',
                'data' => [],
            ]);
        }

        return HomeAboutResource::make($home);
    }
}
