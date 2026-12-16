<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\BannerResource;
use App\Models\Banner;

class BannerController extends Controller
{
    public function __invoke()
    {
        $banner = Banner::first();
        if (! $banner) {
            return response()->json([
                'message' => 'Not Found',
                'data' => [],
            ]);
        }

        return BannerResource::make($banner);
    }
}
