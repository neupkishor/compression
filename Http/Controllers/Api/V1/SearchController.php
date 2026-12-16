<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\PropertyResource;
use App\Models\Property;
use App\Services\RealtoCrmPublicApi;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request, RealtoCrmPublicApi $realto)
    {
        // Premium listings remain sourced from the local database; all other search results use Realto CRM.
        if (! $request->boolean('premium')) {
            $searchTerm = trim((string) $request->input('search', $request->input('words', '')));
            if ($request->filled('location')) {
                $searchTerm = trim($searchTerm . ' ' . $request->input('location'));
            }

            $page = $realto->properties(['search' => $searchTerm], 1, 20, false);
            $items = array_map(fn (array $property) => $realto->toWebsiteProperty($property), $page['properties']);

            return response()->json($realto->paginatedResponse($page, $items));
        }

        $query = Property::query();
        $query->where('for', '!=', 'sold');
        $query->when($request->has('minPrice'), function ($q) use ($request) {
            $minPrice = (int)$request->minPrice;

            // This creates a virtual column for numerical price comparison
            $priceExpression = "CASE 
                WHEN price REGEXP '^[0-9]+$' THEN CAST(price AS DECIMAL)
                WHEN price LIKE '%CRORE%' AND price LIKE '%LAKH%' THEN 
                    (CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(price, ' CRORE', 1), ' ', -1) AS DECIMAL) * 10000000) + 
                    (CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(SUBSTRING_INDEX(price, ' CRORE ', -1), ' LAKH', 1), ' ', -1) AS DECIMAL) * 100000)
                WHEN price LIKE '%CRORE%' THEN 
                    CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(price, ' CRORE', 1), ' ', -1) AS DECIMAL) * 10000000
                WHEN price LIKE '%LAKH%' THEN 
                    CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(price, ' LAKH', 1), ' ', -1) AS DECIMAL) * 100000
                ELSE 0 
            END";

            $q->whereRaw("$priceExpression >= ?", [$minPrice]);
        });

        $query->when($request->has('maxPrice'), function ($q) use ($request) {
            $maxPrice = (int)$request->maxPrice;

            // Same price expression as above
            $priceExpression = "CASE 
                WHEN price REGEXP '^[0-9]+$' THEN CAST(price AS DECIMAL)
                WHEN price LIKE '%CRORE%' AND price LIKE '%LAKH%' THEN 
                    (CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(price, ' CRORE', 1), ' ', -1) AS DECIMAL) * 10000000) + 
                    (CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(SUBSTRING_INDEX(price, ' CRORE ', -1), ' LAKH', 1), ' ', -1) AS DECIMAL) * 100000)
                WHEN price LIKE '%CRORE%' THEN 
                    CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(price, ' CRORE', 1), ' ', -1) AS DECIMAL) * 10000000
                WHEN price LIKE '%LAKH%' THEN 
                    CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(price, ' LAKH', 1), ' ', -1) AS DECIMAL) * 100000
                ELSE 0 
            END";

            $q->whereRaw("$priceExpression <= ?", [$maxPrice]);
        });

        $query->when($request->has('propertyType'), function ($q) use ($request) {
            $q->where('type', $request->propertyType);
        });

        $query->when($request->has('location'), function ($q) use ($request) {
            $q->where('location', $request->location);
        });

        $query->when($request->has('propertyFor'), function ($q) use ($request) {
            $q->where('for', $request->propertyFor);
        });

        $query->when($request->has('premium'), function ($q) use ($request) {
            $q->where('is_premium', $request->premium);
        });

        $query->when($request->has('words'), function ($q) use ($request) {
            $searchWords = $request->words;
            $q->where(function ($q) use ($searchWords) {
                $q->where('name', 'like', "%{$searchWords}%")
                    ->orWhere('description', 'like', "%{$searchWords}%")
                    ->orWhere('location', 'like', "%{$searchWords}%")
                    ->orWhere('code', 'like', "%{$searchWords}%");
            });
        });

        $query->when($request->has('new_listing'), function ($q) {
            $q->latest();
        });

        $query->with('facilities')->orderBy('created_at', 'desc');

        $properties = $query->paginate(6);

        return PropertyResource::collection($properties);
    }
}
