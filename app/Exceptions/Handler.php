<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        QueryException::class => \Psr\Log\LogLevel::CRITICAL,
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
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
        $this->reportable(function (Throwable $e) {
            // Log production errors with context
            if (config('app.env') === 'production') {
                \Log::channel('daily')->error('Production Error', [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'url' => request()->url(),
                    'method' => request()->method(),
                    'ip' => request()->ip(),
                    'user_id' => auth()->id(),
                ]);
            }
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response
     */
    public function render($request, Throwable $exception)
    {
        // Ensure API routes always return JSON
        if ($request->is('api/*') || $request->expectsJson()) {
            return $this->handleApiException($request, $exception);
        }

        return parent::render($request, $exception);
    }

    /**
     * Handle API exceptions with consistent JSON responses.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleApiException($request, Throwable $exception)
    {
        $statusCode = 500;
        $error = 'Internal Server Error';
        $message = 'An unexpected error occurred';
        $details = null;

        // Determine error type and status code
        if ($exception instanceof ValidationException) {
            $statusCode = 422;
            $error = 'Validation Error';
            $message = 'The given data was invalid';
            $details = $exception->errors();
        } elseif ($exception instanceof ModelNotFoundException) {
            $statusCode = 404;
            $error = 'Not Found';
            $message = 'Resource not found';
        } elseif ($exception instanceof NotFoundHttpException) {
            $statusCode = 404;
            $error = 'Not Found';
            $message = 'Endpoint not found';
        } elseif ($exception instanceof MethodNotAllowedHttpException) {
            $statusCode = 405;
            $error = 'Method Not Allowed';
            $message = 'HTTP method not allowed for this endpoint';
        } elseif ($exception instanceof AuthenticationException) {
            $statusCode = 401;
            $error = 'Unauthenticated';
            $message = $exception->getMessage();
        } elseif ($exception instanceof QueryException) {
            $statusCode = 500;
            $error = 'Database Error';
            $message = 'A database error occurred';
            // Log full SQL error for debugging
            \Log::error('Database Query Error: ' . $exception->getMessage());
        }

        // Build response
        $response = [
            'success' => false,
            'error' => $error,
            'message' => $message,
        ];

        // Add validation errors if present
        if ($details) {
            $response['errors'] = $details;
        }

        // Add debug info in non-production environments
        if (config('app.debug')) {
            $response['debug'] = [
                'exception' => get_class($exception),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTrace(),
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
        return response()->json([
            'success' => false,
            'error' => 'Unauthenticated',
            'message' => $exception->getMessage(),
        ], 401);
    }
}
