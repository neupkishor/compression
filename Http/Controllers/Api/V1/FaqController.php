<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\FaqResource;
use App\Models\FAQ;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __invoke()
    {

        $faq = FAQ::latest()->take(15)->get();
        if (! $faq) {
            return response()->json([
                'message' => 'Not Found',
                'data' => [],
            ]);
        }

        return FaqResource::collection($faq);
        //
    }
}
