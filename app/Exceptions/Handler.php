<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        \Illuminate\Database\QueryException::class => \Psr\Log\LogLevel::CRITICAL,
        \Illuminate\Database\Eloquent\ModelNotFoundException::class => \Psr\Log\LogLevel::WARNING,
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        \Illuminate\Auth\AuthenticationException::class,
        \Illuminate\Validation\ValidationException::class,
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        // Log all exceptions with detailed context
        $this->reportable(function (Throwable $e) {
            $context = [
                'url' => request()->fullUrl(),
                'method' => request()->method(),
                'ip' => request()->ip(),
                'user_id' => auth()->id(),
            ];
            
            if ($e instanceof QueryException) {
                \Log::error('Database Error: ' . $e->getMessage(), $context);
            } elseif ($e instanceof ModelNotFoundException) {
                \Log::warning('Model Not Found: ' . $e->getMessage(), $context);
            } else {
                \Log::error('Exception: ' . $e->getMessage(), array_merge($context, [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]));
            }
        });

        // Render all exceptions as JSON for API requests
        $this->renderable(function (Throwable $e, $request) {
            if ($request->expectsJson() || $request->is('api/*') || $request->is('api')) {
                return $this->handleApiException($e);
            }
        });
    }

    /**
     * Handle API exceptions and return JSON responses.
     *
     * @param  \Throwable  $e
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleApiException(Throwable $e)
    {
        $statusCode = 500;
        $response = [
            'success' => false,
            'message' => 'Internal Server Error',
        ];

        // Determine status code and message based on exception type
        if ($e instanceof ValidationException) {
            $statusCode = 422;
            $response['message'] = 'Validation failed';
            $response['errors'] = $e->errors();
        } elseif ($e instanceof AuthenticationException) {
            $statusCode = 401;
            $response['message'] = 'Unauthenticated';
            $response['error'] = 'Please login to access this resource';
        } elseif ($e instanceof ModelNotFoundException) {
            $statusCode = 404;
            $response['message'] = 'Resource not found';
            $response['error'] = 'The requested resource does not exist';
        } elseif ($e instanceof NotFoundHttpException) {
            $statusCode = 404;
            $response['message'] = 'Endpoint not found';
            $response['error'] = 'The requested endpoint does not exist';
        } elseif ($e instanceof MethodNotAllowedHttpException) {
            $statusCode = 405;
            $response['message'] = 'Method not allowed';
            $response['error'] = 'The HTTP method is not supported for this endpoint';
        } elseif ($e instanceof ThrottleRequestsException) {
            $statusCode = 429;
            $response['message'] = 'Too many requests';
            $response['error'] = 'Please slow down and try again later';
        } elseif ($e instanceof QueryException) {
            $statusCode = 503;
            $response['message'] = 'Database error';
            $response['error'] = config('app.debug') ? $e->getMessage() : 'A database error occurred. Please try again later.';
        } elseif ($e instanceof HttpException) {
            $statusCode = $e->getStatusCode();
            $response['message'] = $e->getMessage() ?: 'An error occurred';
        }

        // Add debug information in development mode
        if (config('app.debug')) {
            $response['debug'] = [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => collect($e->getTrace())->map(function ($trace) {
                    return [
                        'file' => $trace['file'] ?? null,
                        'line' => $trace['line'] ?? null,
                        'function' => $trace['function'] ?? null,
                    ];
                })->take(10)->toArray(),
            ];
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Convert an authentication exception into a JSON response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Auth\AuthenticationException  $exception
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
                'error' => 'Please login to access this resource'
            ], 401);
        }

        return redirect()->guest($exception->redirectTo() ?? route('login'));
    }

    /**
     * Convert a validation exception into a JSON response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Validation\ValidationException  $exception
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response
     */
    protected function invalidJson($request, ValidationException $exception)
    {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $exception->errors(),
        ], $exception->status);
    }
}
