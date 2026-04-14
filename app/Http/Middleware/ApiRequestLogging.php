<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ApiRequestLogging
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);
        
        // Log incoming request
        $this->logRequest($request);
        
        // Process request
        $response = $next($request);
        
        // Log response
        $this->logResponse($request, $response, $startTime);
        
        return $response;
    }

    /**
     * Log the incoming request.
     */
    protected function logRequest(Request $request): void
    {
        $context = [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'user_id' => auth()->id(),
        ];

        // Log request body for non-GET requests (excluding sensitive data)
        if (!in_array($request->method(), ['GET', 'HEAD'])) {
            $body = $request->except(['password', 'password_confirmation', 'current_password', 'token']);
            if (!empty($body)) {
                $context['body'] = $body;
            }
        }

        Log::info('API Request: ' . $request->method() . ' ' . $request->path(), $context);
    }

    /**
     * Log the response.
     */
    protected function logResponse(Request $request, Response $response, float $startTime): void
    {
        $duration = round((microtime(true) - $startTime) * 1000, 2);
        $statusCode = $response->getStatusCode();
        
        $context = [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status_code' => $statusCode,
            'duration_ms' => $duration,
            'user_id' => auth()->id(),
        ];

        // Log based on status code
        if ($statusCode >= 500) {
            Log::error('API Response: ' . $request->method() . ' ' . $request->path() . ' - ' . $statusCode . ' (' . $duration . 'ms)', $context);
        } elseif ($statusCode >= 400) {
            Log::warning('API Response: ' . $request->method() . ' ' . $request->path() . ' - ' . $statusCode . ' (' . $duration . 'ms)', $context);
        } else {
            Log::info('API Response: ' . $request->method() . ' ' . $request->path() . ' - ' . $statusCode . ' (' . $duration . 'ms)', $context);
        }

        // Log slow requests (> 2 seconds)
        if ($duration > 2000) {
            Log::warning('Slow API Request: ' . $request->method() . ' ' . $request->path() . ' took ' . $duration . 'ms', $context);
        }
    }
}
