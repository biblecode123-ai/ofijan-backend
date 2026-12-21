<?php

namespace App\\Http\\Middleware;

use Closure;
use Illuminate\\Http\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class CacheResponseHeaders
{
    private array $cacheableRoutes = [
        'api/departments' => 3600,
        'api/v1/departments' => 3600,
        'api/colleges' => 3600,
        'api/v1/colleges' => 3600,
        'api/exam-categories' => 1800,
        'api/v1/exam-categories' => 1800,
        'api/topics' => 1800,
        'api/v1/topics' => 1800,
        'api/exams/public' => 300,
        'api/v1/exams/public' => 300,
        'api/platform-stats' => 300,
        'api/general/info' => 3600,
        'api/homepage' => 60,
        'api/leaderboard' => 300,
        'api/v1/leaderboard' => 300,
    ];

    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        if ($request->isMethod('GET') && $response->isSuccessful()) {
            $uri = $request->path();
            $maxAge = $this->getCacheDuration($uri);

            if ($maxAge > 0) {
                // Mark only explicitly allowlisted successful GET responses as
                // public. SecurityHeaders uses this marker to retain the
                // default no-store policy for every other API response.
                $request->attributes->set('_ofijan_public_cacheable', true);

                $etag = md5($response->getContent());
                $staleAge = $maxAge * 5;
                $response->headers->set('Cache-Control', "public, max-age={$maxAge}, s-maxage={$maxAge}, stale-while-revalidate={$staleAge}");
                $response->headers->set('ETag', "\"{$etag}\"");
                $response->headers->set('Last-Modified', $response->headers->get('Last-Modified', gmdate('D, d M Y H:i:s') . ' GMT'));

                // Symfony handles conditional requests, including weak ETags,
                // wildcard validators and If-Modified-Since, while preserving
                // the validators and cache headers on a 304 response.
                $response->isNotModified($request);
            } else {
                $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
                $response->headers->set('Pragma', 'no-cache');
            }
        }

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }

    private function getCacheDuration(string $uri): int
    {
        foreach ($this->cacheableRoutes as $route => $ttl) {
            if (str_starts_with($uri, $route)) {
                return $ttl;
            }
        }

        return 0;
    }
}
