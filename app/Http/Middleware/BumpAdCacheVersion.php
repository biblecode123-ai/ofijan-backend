<?php

namespace App\Http\Middleware;

use App\Services\Ads\AdCache;
use Closure;
use Illuminate\Http\Request;

/**
 * After a successful admin write to the ads system, bump the delivery
 * cache version so the change shows on the next public request.
 */
class BumpAdCacheVersion
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (! in_array($request->getMethod(), ['GET', 'HEAD', 'OPTIONS'], true)
            && method_exists($response, 'getStatusCode') && $response->getStatusCode() < 400) {
            AdCache::bump();
        }

        return $response;
    }
}
