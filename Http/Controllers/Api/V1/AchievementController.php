<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\AchievementResource;
use App\Models\Achievement;

class AchievementController extends Controller
{
    public function __invoke()
    {
        return AchievementResource::collection(Achievement::all());
    }
}
