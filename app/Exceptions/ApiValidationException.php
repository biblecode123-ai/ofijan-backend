<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

/**
 * Validation failure that keeps the API's {success,message,errors,meta}
 * envelope instead of Laravel's default {message,errors} payload.
 */
class ApiValidationException extends ValidationException
{
    public function render($request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage() ?: 'Validation failed',
            'errors' => $this->errors(),
            'meta' => ['version' => 'v1'],
        ], 422);
    }
}
