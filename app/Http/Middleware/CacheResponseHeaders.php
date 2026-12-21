<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CacheResponseHeaders
{
    /**
     * Exact public GET paths only. Do not use broad prefixes here: several
     * resource groups also contain authenticated routes and exam-content gates.
     */
    private array $cacheableRoutes = [
        'api/departments' => 3600,
        'api/departments/list-all' => 3600,
        'api/v1/departments' => 3600,
        'api/v1/departments/list-all' => 3600,
        'api/colleges' => 3600,
        'api/colleges/list-all' => 3600,
        'api/v1/colleges' => 3600,
        'api/v1/colleges/list-all' => 3600,
        'api/exam-categories' => 1800,
        'api/v1/exam-categories' => 1800,
        'api/v1/exam-categories/popular' => 1800,
        'api/v1/exam-categories/test' => 1800,
        'api/v1/exam-categories/statistics' => 1800,
        'api/v1/exam-categories/distribution' => 1800,
        'api/topics' => 1800,
        'api/topics/grouped' => 1800,
        'api/v1/topics' => 1800,
        'api/v1/topics/grouped' => 1800,
        'api/exams/public' => 300,
        'api/exams/public/categories' => 300,
        'api/v1/exams/public' => 300,
        'api/v1/exams/public/categories' => 300,
        'api/platform-stats' => 300,
        'api/v1/platform-stats' => 300,
        'api/general/info' => 3600,
        'api/v1/general/info' => 3600,
        'api/homepage' => 60,
        'api/v1/homepage' => 60,
        'api/v1/homepage/most-attempted' => 60,
        'api/v1/homepage/departments' => 60,
    ];

    /** Public parameterized routes whose full route shape is known. */
    private array $cacheableRoutePatterns = [
        '#^api/v1/topics/chapter/[0-9]+$#' => 1800,
        '#^api/exams/public/category/[0-9]+$#' => 300,
        '#^api/v1/exams/public/category/[0-9]+$#' => 300,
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
                // public. SecurityHeaders retains no-store for all other APIs.
                // Mark only explicitly allowlisted successful GET requests public.
                $request->attributes->set('_ofijan_public_cacheable', true);

                $etag = md5($response->getContent());
                $staleAge = $maxAge * 5;
                $response->headers->set('Cache-Control', "public, max-age={$maxAge}, s-maxage={$maxAge}, stale-while-revalidate={$staleAge}");
                $response->headers->set('ETag', '"' . $etag . '"');
                $response->headers->set('Last-Modified', $response->headers->get('Last-Modified', gmdate('D, d M Y H:i:s') . ' GMT'));

                // Symfony handles weak/wildcard ETags and date validators,
                // retaining cache validators when it converts the response to 304.
                // Symfony handles weak/wildcard ETags and date validators.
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
        if (isset($this->cacheableRoutes[$uri])) {
            return $this->cacheableRoutes[$uri];
        }

        foreach ($this->cacheableRoutePatterns as $pattern => $ttl) {
            if (preg_match($pattern, $uri) === 1) {
                return $ttl;
            }
        }

        return 0;
    }
}
