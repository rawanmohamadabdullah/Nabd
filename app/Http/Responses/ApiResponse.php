<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

class ApiResponse
{
    public static function success(mixed $data = null, string $message = 'تمت العملية بنجاح.', int $status = 200): JsonResponse
    {
        if ($data instanceof ResourceCollection && $data->resource instanceof LengthAwarePaginator) {
            $data = [
                'items' => $data->collection,
                'pagination' => [
                    'current_page' => $data->resource->currentPage(),
                    'last_page' => $data->resource->lastPage(),
                    'per_page' => $data->resource->perPage(),
                    'total' => $data->resource->total(),
                ],
            ];
        }

        return self::make(true, $message, $data, $status);
    }

    /**
     * @param  array<string, string>  $headers
     */
    public static function error(string $message, int $status, mixed $data = null, array $headers = []): JsonResponse
    {
        return self::make(false, $message, $data, $status, $headers);
    }

    /**
     * @param  array<string, string>  $headers
     */
    private static function make(bool $ok, string $message, mixed $data, int $status, array $headers = []): JsonResponse
    {
        return response()->json(
            ['status' => $ok, 'message' => $message, 'data' => $data],
            $status,
            $headers,
            JSON_UNESCAPED_UNICODE,
        );
    }
}
