<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    //
    public function __invoke()
    {
        return TestimonialResource::collection(Testimonial::all());
    }
}
