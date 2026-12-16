<?php

namespace App\Http\Controllers\Api\V1;

use App\Services\RealtoCrmPublicApi;
use Illuminate\Http\Request;

class RealtoSearchCheckController extends Controller
{
    /** Proxy a live Realto search for diagnostics without exposing server credentials. */
    public function __invoke(Request $request, RealtoCrmPublicApi $realto)
    {
        $search = trim((string) $request->query('search', ''));

        if ($search === '') {
            return response()->json([
                'success' => false,
                'error' => ['code' => 'search_required', 'description' => 'Provide a non-empty search query.'],
            ], 422);
        }

        $response = $realto->liveSearch($search);

        if (! $response['success']) {
            return response()->json([
                'success' => false,
                'error' => $response['error'],
                'result' => ['upstream_status' => $response['upstream_status'] ?? null],
            ], $response['status']);
        }

        $payload = $response['payload'];
        $data = is_array($payload['data']['data'] ?? null) ? $payload['data']['data'] : [];

        return response()->json([
            'success' => true,
            'result' => [
                'upstream_status' => $response['status'],
                'total' => (int) ($payload['data']['total'] ?? count($data)),
                'page' => (int) ($payload['data']['page'] ?? 1),
                'limit' => (int) ($payload['data']['limit'] ?? count($data)),
                'pages' => (int) ($payload['data']['pages'] ?? 1),
                'properties' => $data,
            ],
        ]);
    }
}
