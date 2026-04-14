<?php

namespace App\Http\Controllers\Traits;

trait ApiResponseTrait
{
    /**
     * Return a success JSON response.
     *
     * @param mixed $data
     * @param string $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    protected function successResponse($data = null, string $message = 'Success', int $statusCode = 200)
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return an error JSON response.
     *
     * @param string $message
     * @param int $statusCode
     * @param array|null $errors
     * @param \Exception|null $exception
     * @return \Illuminate\Http\JsonResponse
     */
    protected function errorResponse(string $message = 'Error', int $statusCode = 400, ?array $errors = null, ?\Exception $exception = null)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        // Add debug info in non-production environments
        if (config('app.debug') && $exception) {
            $response['debug'] = [
                'exception' => get_class($exception),
                'error_message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ];
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return a validation error response.
     *
     * @param array $errors
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function validationErrorResponse(array $errors, string $message = 'Validation failed')
    {
        return $this->errorResponse($message, 422, $errors);
    }

    /**
     * Return a not found error response.
     *
     * @param string $resource
     * @return \Illuminate\Http\JsonResponse
     */
    protected function notFoundResponse(string $resource = 'Resource')
    {
        return $this->errorResponse($resource . ' not found', 404);
    }

    /**
     * Return a server error response with logging.
     *
     * @param string $message
     * @param \Exception|null $exception
     * @param string $logContext
     * @return \Illuminate\Http\JsonResponse
     */
    protected function serverErrorResponse(string $message = 'Internal Server Error', ?\Exception $exception = null, string $logContext = '')
    {
        // Log the error for production debugging
        if ($exception) {
            $logMessage = $logContext ? "[{$logContext}] " : '';
            $logMessage .= $exception->getMessage();
            
            \Log::error($logMessage, [
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ]);
        }

        return $this->errorResponse($message, 500, null, $exception);
    }

    /**
     * Wrap paginated data in a consistent format.
     *
     * @param mixed $paginatedData
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function paginatedResponse($paginatedData, string $message = 'Success')
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $paginatedData->items(),
            'pagination' => [
                'current_page' => $paginatedData->currentPage(),
                'per_page' => $paginatedData->perPage(),
                'total' => $paginatedData->total(),
                'total_pages' => $paginatedData->lastPage(),
            ],
        ]);
    }
}
