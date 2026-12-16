<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PropertyRequest as PRequest;
use App\Models\PropertyRequest;

class PropertyRequestController extends Controller
{
    public function store(PRequest $request)
    {
        $request = PropertyRequest::create($request->validated());
        if ($request) {
            return response()->json(['message' => 'Success']);
        }

        return response()->json(['message' => 'Error']);
    }
}
