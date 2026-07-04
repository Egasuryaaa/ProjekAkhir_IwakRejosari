<?php

namespace App\Traits;

/**
 * API Response Trait
 *
 * @method \Illuminate\Http\JsonResponse successResponse($data = null, $message = 'Success', $code = 200)
 * @method \Illuminate\Http\JsonResponse errorResponse($message = 'Error', $code = 400, $errors = null)
 * @method \Illuminate\Http\JsonResponse validationError($errors, $message = 'Validation failed')
 * @method \Illuminate\Http\JsonResponse notFoundResponse($message = 'Resource not found')
 * @method \Illuminate\Http\JsonResponse unauthorizedResponse($message = 'Unauthorized')
 * @method \Illuminate\Http\JsonResponse forbiddenResponse($message = 'Forbidden')
 * @method \Illuminate\Http\JsonResponse success($message = 'Success', $data = null, $code = 200)
 * @method \Illuminate\Http\JsonResponse error($message = 'Error', $errors = null, $code = 400)
 */
trait ApiResponse
{
    /**
     * Return a success JSON response.
     */
    protected function successResponse($data = null, $message = 'Success', $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ], $code);
    }

    /**
     * Return an error JSON response.
     */
    protected function errorResponse($message = 'Error', $code = 400, $errors = null)
    {
        $response = [
            'success' => false,
            'message' => $message,
            'timestamp' => now()->toISOString(),
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Return a validation error response.
     */
    protected function validationError($errors, $message = 'Validation failed')
    {
        return $this->errorResponse($message, 422, $errors);
    }

    /**
     * Return a not found response.
     */
    protected function notFoundResponse($message = 'Resource not found')
    {
        return $this->errorResponse($message, 404);
    }

    /**
     * Return an unauthorized response.
     */
    protected function unauthorizedResponse($message = 'Unauthorized')
    {
        return $this->errorResponse($message, 401);
    }

    /**
     * Return a forbidden response.
     */
    protected function forbiddenResponse($message = 'Forbidden')
    {
        return $this->errorResponse($message, 403);
    }

    /**
     * Alias for successResponse with different parameter order
     */
    protected function success($message = 'Success', $data = null, $code = 200)
    {
        return $this->successResponse($data, $message, $code);
    }

    /**
     * Alias for errorResponse with different parameter order
     */
    protected function error($message = 'Error', $errors = null, $code = 400)
    {
        return $this->errorResponse($message, $code, $errors);
    }
}
