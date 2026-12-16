<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\PropertyResource;

class TeamPropertyController extends Controller
{
    /**
     * Get all properties listed by a specific team member
     *
     * @param Request $request
     * @param int $teamId
     * @return JsonResponse
     */
    public function getPropertiesByTeam(Request $request, $teamId): JsonResponse
    {
        $properties = Property::where('team_id', $teamId)
            ->with(['facilities', 'media'])
            ->paginate(12);

        if ($properties->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No properties found for this team member',
                'data' => []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Properties retrieved successfully',
            'data' => $properties
        ]);
    }
}
