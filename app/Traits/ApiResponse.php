<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Send a success response.
     *
     * @param mixed $data
     * @param string $message
     * @param int $code
     * @return JsonResponse
     */
    protected function successResponse($data = [], string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * Send an error response.
     *
     * @param string $message
     * @param mixed $errors
     * @param int $code
     * @return JsonResponse
     */
    protected function errorResponse(string $message = 'Error', $errors = [], int $code = 400): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Send a pagination response.
     *
     * @param mixed $resource (ResourceCollection or LengthAwarePaginator)
     * @param string $message
     * @return JsonResponse
     */
    protected function paginationResponse($resource, string $message = 'Data retrieved successfully'): JsonResponse
    {
        // Check if it's a paginator instance or a resource collection with pagination
        if (method_exists($resource, 'response')) {
            $paginated = $resource->response()->getData(true);
        } else {
            $paginated = [
                'data' => $resource->items(),
                'meta' => [
                    'current_page' => $resource->currentPage(),
                    'last_page' => $resource->lastPage(),
                    'per_page' => $resource->perPage(),
                    'total' => $resource->total(),
                ]
            ];
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $paginated['data'] ?? [],
            'meta' => $paginated['meta'] ?? []
        ], 200);
    }
}
