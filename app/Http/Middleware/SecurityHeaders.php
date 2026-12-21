<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is('api/*') || $request->expectsJson()) {
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('X-Frame-Options', 'DENY');
            $response->headers->set('X-XSS-Protection', '1; mode=block');
            $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->headers->set(
                'Content-Security-Policy',
                "default-src 'self' https:; script-src 'self' 'unsafe-inline' https:; style-src 'self' 'unsafe-inline' https:; img-src 'self' data: https: blob:; font-src 'self' data:; connect-src 'self' https: http://localhost:* ws://localhost:*;"
            );
            $response->headers->set('Server', 'Ofijan API');

            // Default to no-store. Only the explicit public GET allowlist in
            // CacheResponseHeaders may opt a response into public caching.
            $isExplicitlyPublicCacheable = $request->attributes->get('_ofijan_public_cacheable') === true;

            if (! $isExplicitlyPublicCacheable) {
                $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
                $response->headers->set('Pragma', 'no-cache');
            }
        }

        return $response;
    }
}
