<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\PropertyResource;
use App\Models\Property;
use App\Services\RealtoCrmPublicApi;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function locations(Request $request)
    {
        $searchWords = $request->searchWords;
        $query = Property::query();

        $query->where(function ($q) use ($searchWords) {
            $q->where('location', 'like', "%{$searchWords}%");
        });

        $properties = $query->get(['location']);

        return $properties->pluck('location');
    }

    public function similarProperties(Request $request)
    {

        $property = Property::where('slug', $request->slug)->first();

        if (!$property) {
            return response()->json(['message', 'No property']);
        }

        $location = $property->location;

        $price = $property->price;

        // Get similar location properties

        $similarLocationProperties = Property::where('location', $location)

            ->where('id', '!=', $property->id)
            ->where('for', '!=', 'sold')
            ->with(['facilities'])
            ->limit(2)
            ->get();

        // Get similar price properties

        $similarPriceProperties = Property::where('price', $price)

            ->where('id', '!=', $property->id)
            ->where('for', '!=', 'sold')
            ->with(['facilities', 'media'])
            ->limit(4)
            ->get();

        // Total number of properties needed
        $total = 4;

        // Determine number of price properties needed

        if ($similarLocationProperties->count() == 2) {

            $priceLimit = 2;
        } elseif ($similarLocationProperties->count() == 1) {

            $priceLimit = 3;
        } else {
            $priceLimit = 4;
        }
        // Take only needed price properties
        $similarPriceProperties = $similarPriceProperties->take($priceLimit);
        // Merge location and price properties
        $mergedProperties = $similarLocationProperties->merge($similarPriceProperties);

        return PropertyResource::collection($mergedProperties);
    }

    public function increaseViews(Request $request)
    {
        $property = Property::find($request->id);
        if ($property->first()) {
            $property->increment('views');

            return response()->json(['message' => 'Views Increased'], 200);
        } else {
            return response()->json(['message' => 'Property Not Found'], 200);
        }
    }

    public function singleProperty($slug)
    {
        $property = Property::where('slug', $slug)->with('facilities')->first();
        if ($property) {
            return new PropertyResource($property);
        }

        return response()->json(['message' => 'Property Not Found'], 200);
    }

    public function filterProperties($type, $for)
    {
        $properties = Property::where('type', $type)->where('for', $for)->with('facilities')->paginate(9);

        return PropertyResource::collection($properties);
    }

    //    FOR FRONTEND
    /** Fetch unfiltered Realto listings for the homepage's property groups. */
    public function featuredPropertiesForHomepage(RealtoCrmPublicApi $realto)
    {
        $limits = [
            'land' => 8,
            'house' => 8,
            'apartment' => 8,
            'commercialproperty' => 8,
            'semicommercialproperty' => 8,
        ];
        $properties = [];
        foreach (['sale', 'rent'] as $for) {
            foreach ($limits as $type => $limit) {
                $listingType = $for === 'sale' ? 'for-sale' : 'for-rent';
                $page = $realto->properties([
                    'listingType' => $listingType,
                    'isPremium' => 'false',
                    'sort' => 'newest',
                ], 1, $limit);
                $properties[$for][$type] = array_map(
                    fn (array $property) => $realto->toWebsiteProperty($property),
                    $page['properties']
                );
            }
        }
        return $properties;
    }

    public function premiumPropertiesForHomepage(Request $request)
    {
        $type = $request->type;
        if ($type == 'paginated') {
            return PropertyResource::collection(
                Property::premium()
                    ->where('for', '!=', 'sold')
                    ->where('for', '!=', 'rented')
                    ->latest()
                    ->with('facilities')
                    ->paginate(9)
            );
        }
        return PropertyResource::collection(
            Property::premium()
                ->where('for', '!=', 'sold')
                ->where('for', '!=', 'rented')
                ->latest()
                ->with('facilities')
                ->take(5)->get()
        );
    }

    public function newListings(Request $request, RealtoCrmPublicApi $realto)
    {
        $type = $request->type;
        $pageNumber = $type === 'paginated' ? max(1, (int) $request->query('page', 1)) : 1;
        $limit = $type === 'paginated' ? 9 : 5;
        $result = $realto->properties(['isPremium' => 'false', 'sort' => 'newest'], $pageNumber, $limit, true, true);
        $items = array_map(fn (array $property) => $realto->toWebsiteProperty($property), $result['properties']);

        if ($type !== 'paginated') {
            return response()->json(['data' => $items]);
        }

        return response()->json($realto->paginatedResponse($result, $items));
    }

    public function underConstructionProperties(Request $request)
    {
        $type = $request->type;
        if ($type == 'paginated') {
            return PropertyResource::collection(
                Property::where('for', 'under-construction')
                    ->with('facilities')
                    ->paginate(9)
            );
        }
        return PropertyResource::collection(
            Property::where('for', 'under-construction')->with('facilities')->take(5)->get()
        );
    }

    public function soldProperties(Request $request)
    {
        $type = $request->type;
        if ($type == 'paginated') {
            return PropertyResource::collection(
                Property::whereIn('for', ['sold', 'rented'])
                    ->orderByDesc('sold_date')
                    ->orderByDesc('updated_at')
                    ->with('facilities')
                    ->paginate(9)
            );
        }
        return PropertyResource::collection(
            Property::whereIn('for', ['sold', 'rented'])
                ->orderByDesc('sold_date')
                ->orderByDesc('updated_at')
                ->with('facilities')
                ->take(5)->get()
        );
    }
    //    FOR COMPARE PAGE
    public function searchForCompare($name)
    {

        $properties = Property::query()
            ->where('name', 'like', '%' . $name . '%')
            ->orWhere('code', 'like', '%' . $name . '%')
            ->with('facilities')
            ->get();

        return PropertyResource::collection($properties);
    }

    //TOP LISTING PAGE
    public function topListings(RealtoCrmPublicApi $realto)
    {
        $result = $realto->properties([
            'isPremium' => 'false',
            'sort' => 'newest',
        ], 1, 15);

        $properties = is_array($result['properties'] ?? null) ? $result['properties'] : [];

        return array_map(
            fn (array $property) => $realto->toWebsiteProperty($property),
            array_values(array_filter($properties, 'is_array'))
        );
    }
}
