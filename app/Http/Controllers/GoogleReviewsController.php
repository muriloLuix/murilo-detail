<?php

namespace App\Http\Controllers;

use App\Services\GoogleReviewsService;
use Illuminate\Http\JsonResponse;

class GoogleReviewsController extends Controller
{
    public function __invoke(GoogleReviewsService $service): JsonResponse
    {
        $payload = $service->getReviews();
        $cacheSeconds = max(60, (int) business('google_reviews_cache_seconds', 21600));

        return response()
            ->json($payload)
            ->header('Cache-Control', 'public, s-maxage='.$cacheSeconds.', stale-while-revalidate=86400');
    }
}
