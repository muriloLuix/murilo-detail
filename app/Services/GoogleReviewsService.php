<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GoogleReviewsService
{
    public function getReviews(): array
    {
        $cacheSeconds = max(60, (int) business('google_reviews_cache_seconds', 21600));

        return Cache::remember('google_reviews_payload', $cacheSeconds, function () {
            $fromApi = $this->fetchFromPlacesApi();
            if ($fromApi !== null) {
                return $fromApi;
            }

            return $this->loadFallback();
        });
    }

    private function fetchFromPlacesApi(): ?array
    {
        $apiKey = business('google_places_api_key');
        $placeId = business('google_place_id');

        if (! $apiKey || ! $placeId) {
            return null;
        }

        try {
            $response = Http::timeout(8)
                ->get('https://maps.googleapis.com/maps/api/place/details/json', [
                    'place_id' => $placeId,
                    'fields' => 'name,rating,user_ratings_total,reviews,url',
                    'language' => 'pt-BR',
                    'region' => 'br',
                    'key' => $apiKey,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $json = $response->json();
            if (($json['status'] ?? '') !== 'OK') {
                Log::warning('Google Places status inesperado', [
                    'status' => $json['status'] ?? null,
                ]);

                return null;
            }

            $result = $json['result'] ?? [];
            $mapsUrl = (string) (business('google_maps_url') ?: ($result['url'] ?? ''));

            $reviews = [];
            foreach (array_slice($result['reviews'] ?? [], 0, 6) as $review) {
                $reviews[] = [
                    'author' => (string) ($review['author_name'] ?? 'Cliente Google'),
                    'authorPhoto' => (string) ($review['profile_photo_url'] ?? ''),
                    'rating' => isset($review['rating']) ? (int) $review['rating'] : null,
                    'text' => (string) ($review['text'] ?? ''),
                    'relativeDate' => (string) ($review['relative_time_description'] ?? ''),
                    'publishedAt' => isset($review['time'])
                        ? gmdate('c', (int) $review['time'])
                        : '',
                ];
            }

            return [
                'source' => 'google',
                'rating' => isset($result['rating']) ? (float) $result['rating'] : null,
                'reviewCount' => isset($result['user_ratings_total'])
                    ? (int) $result['user_ratings_total']
                    : null,
                'googleMapsUrl' => $mapsUrl,
                'reviews' => $reviews,
            ];
        } catch (Throwable $e) {
            Log::warning('Falha ao buscar avaliações Google Places', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function loadFallback(): array
    {
        $path = storage_path('app/reviews-fallback.json');
        $mapsUrl = (string) business('google_maps_url', '');

        $payload = [
            'source' => 'fallback',
            'rating' => null,
            'reviewCount' => null,
            'googleMapsUrl' => $mapsUrl,
            'reviews' => [],
        ];

        if (! is_readable($path)) {
            return $payload;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (! is_array($decoded)) {
            return $payload;
        }

        return [
            'source' => 'fallback',
            'rating' => $decoded['rating'] ?? null,
            'reviewCount' => $decoded['reviewCount'] ?? null,
            'googleMapsUrl' => (string) ($decoded['googleMapsUrl'] ?: $mapsUrl),
            'reviews' => is_array($decoded['reviews'] ?? null) ? $decoded['reviews'] : [],
        ];
    }
}
