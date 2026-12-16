<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\CompanyDetailResource;
use App\Models\CompanyDetail;

class CompanyDetailController extends Controller
{
    public function __invoke()
    {
        $detail = CompanyDetail::all();
        if ($detail->first()) {
            return new CompanyDetailResource($detail->first());
        } else {
            return response()->json(['message' => 'Company Details Not Found'], 200);
        }
    }
}
