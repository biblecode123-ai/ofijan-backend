<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ApiRequestLogging
{
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        Log::withContext([
            'method' => $request->method(),
            'path' => $request->path(),
            'user_id' => $request->user()?->id,
            'request_id' => $request->attributes->get('request_id'),
        ]);

        // Never log full URLs, query strings, headers, or request bodies:
        // these may contain personal data, credentials, payment references,
        // signed URLs, or webhook payloads.
        $response = $next($request);

        $this->logResponse($request, $response, $startTime);

        return $response;
    }

    protected function logResponse(Request $request, Response $response, float $startTime): void
    {
        $duration = round((microtime(true) - $startTime) * 1000, 2);
        $statusCode = $response->getStatusCode();
        $context = [
            'status_code' => $statusCode,
            'duration_ms' => $duration,
        ];
        $message = 'API Response: ' . $request->method() . ' ' . $request->path();

        if ($statusCode >= 500) {
            Log::error($message, $context);
        } elseif ($statusCode >= 400) {
            Log::warning($message, $context);
        }
    }
}
