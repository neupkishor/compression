<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class RealtoCrmPublicApi
{
    /** Make an uncached live search call with only the search query parameter. */
    public function liveSearch(string $search): array
    {
        if (! config('services.realto_crm.api_key')) {
            return [
                'success' => false,
                'status' => 500,
                'error' => ['code' => 'realto_api_key_missing', 'description' => 'The Realto CRM API key is not configured.'],
            ];
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'X-API-Key' => config('services.realto_crm.api_key'),
                    'Origin' => config('services.realto_crm.origin'),
                ])
                ->timeout(10)
                ->get(rtrim(config('services.realto_crm.base_url'), '/') . '/properties', ['search' => $search]);

            Log::info('Realto CRM live search response.', [
                'search' => $search,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if (! $response->successful()) {
                return [
                    'success' => false,
                    'status' => 502,
                    'error' => [
                        'code' => strtolower((string) ($response->json('errorKey') ?? 'realto_request_failed')),
                        'description' => (string) ($response->json('message') ?? 'Realto CRM rejected the search request.'),
                    ],
                    'upstream_status' => $response->status(),
                ];
            }

            return [
                'success' => true,
                'status' => $response->status(),
                'payload' => $response->json(),
            ];
        } catch (\Throwable $exception) {
            Log::warning('Realto CRM live search request failed.', [
                'search' => $search,
                'message' => $exception->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 502,
                'error' => ['code' => 'realto_unreachable', 'description' => 'Could not reach the Realto CRM API.'],
            ];
        }
    }

    /** Fetch a public property page from Realto CRM using server credentials. */
    public function properties(array $filters = [], int $page = 1, int $limit = 12, bool $includePagination = true, bool $logResponse = false): array
    {
        if (! config('services.realto_crm.api_key')) {
            Log::warning('Realto CRM public API key is not configured.');

            return $this->emptyPage($page, $limit);
        }

        $cacheKey = 'realto-properties-' . sha1(json_encode([$filters, $page, $limit, $includePagination]));

        if ($logResponse) {
            return $this->requestProperties($filters, $page, $limit, $includePagination, true);
        }

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($filters, $page, $limit, $includePagination) {
            return $this->requestProperties($filters, $page, $limit, $includePagination);
        });
    }

    /** Send the authenticated server-side request to Realto CRM. */
    private function requestProperties(array $filters, int $page, int $limit, bool $includePagination, bool $logResponse = false): array
    {
        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'X-API-Key' => config('services.realto_crm.api_key'),
                    'Origin' => config('services.realto_crm.origin'),
                ])
                ->timeout(10)
                ->get(
                    rtrim(config('services.realto_crm.base_url'), '/') . '/properties',
                    $includePagination
                        ? array_merge($filters, ['page' => max(1, $page), 'limit' => min(50, max(1, $limit))])
                        : $filters
                );

            $responseContext = [
                'filters' => $filters,
                'page' => $page,
                'limit' => $limit,
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body(),
            ];

            if (! $response->successful()) {
                Log::warning('Realto CRM property request failed.', $responseContext);

                return $this->emptyPage($page, $limit);
            }

            if ($logResponse) {
                Log::info('Realto CRM property response.', $responseContext);
            }

            $payload = $response->json('data', []);

            return [
                'properties' => is_array($payload['data'] ?? null) ? $payload['data'] : [],
                'total' => (int) ($payload['total'] ?? 0),
                'page' => (int) ($payload['page'] ?? $page),
                'limit' => (int) ($payload['limit'] ?? $limit),
                'pages' => (int) ($payload['pages'] ?? 0),
            ];
        } catch (\Throwable $exception) {
            Log::warning('Realto CRM property request failed.', ['message' => $exception->getMessage()]);

            return $this->emptyPage($page, $limit);
        }
    }

    /** Convert public API listings into the existing site's property card shape. */
    public function toWebsiteProperty(array $property): array
    {
        $type = strtolower((string) ($property['propertyType'] ?? ''));
        $listingType = strtolower((string) ($property['listingType'] ?? ''));
        $photos = $property['media']['photos'] ?? [];
        $cover = collect($photos)->firstWhere('isCover', true) ?? ($photos[0] ?? null);
        $financial = $property['financial'] ?? [];
        $rooms = $property['rooms'] ?? [];
        $location = $property['location'] ?? [];
        $builtArea = $property['builtArea'] ?? [];
        $listingDate = filled($property['listingDate'] ?? null)
            ? Carbon::parse($property['listingDate'])
            : null;

        return [
            'id' => $property['id'] ?? null,
            'slug' => $property['slug'] ?? null,
            'code' => $property['propertyCode'] ?? null,
            'type' => $type,
            'for' => match ($listingType) {
                'for-sale' => 'sale',
                'for-rent' => 'rent',
                'for-lease' => 'lease',
                default => $listingType,
            },
            'name' => $property['title'] ?? '',
            'area' => $builtArea['displayValue'] ?? $builtArea['value'] ?? $builtArea['sqft'] ?? null,
            'location' => $location['address'] ?? '',
            'city' => $location['city'] ?? $location['municipality'] ?? $location['address'] ?? '',
            'price' => $financial['askingPrice'] ?? null,
            'views' => 0,
            'description' => $property['description'] ?? '',
            'youtube_link' => null,
            'tiktok_link' => null,
            'is_featured' => (bool) ($property['isPremium'] ?? false),
            'is_premium' => (bool) ($property['isPremium'] ?? false),
            'features' => implode(', ', array_filter([
                isset($rooms['bedrooms']) ? $rooms['bedrooms'] . ' bedrooms' : null,
                isset($rooms['bathrooms']) ? $rooms['bathrooms'] . ' bathrooms' : null,
            ])),
            'facilities' => [],
            'created_at' => $listingDate?->format('F jS Y'),
            'created_at_human' => $listingDate?->diffForHumans(),
            'images' => array_values(array_filter(array_map(fn ($photo) => $photo['url'] ?? null, $photos))),
            'on_calling' => false,
            'team' => null,
            'team_image' => null,
        ];
    }

    /** Format results like Laravel's paginated JSON resource responses. */
    public function paginatedResponse(array $result, array $items): array
    {
        $page = $result['page'];
        $lastPage = $result['pages'];
        $limit = $result['limit'];
        $total = $result['total'];
        $baseUrl = request()->url();
        $query = request()->query();
        $pageUrl = function (int $number) use ($baseUrl, $query): string {
            return $baseUrl . '?' . http_build_query(array_merge($query, ['page' => $number]));
        };

        return [
            'data' => $items,
            'links' => [
                'first' => $lastPage > 0 ? $pageUrl(1) : null,
                'last' => $lastPage > 0 ? $pageUrl($lastPage) : null,
                'prev' => $page > 1 ? $pageUrl($page - 1) : null,
                'next' => $page < $lastPage ? $pageUrl($page + 1) : null,
            ],
            'meta' => [
                'current_page' => $page,
                'from' => $total > 0 ? (($page - 1) * $limit) + 1 : null,
                'last_page' => $lastPage,
                'links' => [],
                'path' => $baseUrl,
                'per_page' => $limit,
                'to' => $total > 0 ? min($page * $limit, $total) : null,
                'total' => $total,
            ],
        ];
    }

    /** Return an empty result with the same pagination shape as the public API. */
    private function emptyPage(int $page, int $limit): array
    {
        return ['properties' => [], 'total' => 0, 'page' => $page, 'limit' => $limit, 'pages' => 0];
    }
}
