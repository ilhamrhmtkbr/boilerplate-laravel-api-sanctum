<?php

declare(strict_types=1);

namespace App\Presentation\Http\Support;

use App\Application\Shared\DTOs\PaginatedResult;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk respons API yang seragam: {success, message, data?, meta?, errors?}.
 * Pesan diterjemahkan lewat lang/<bahasa>.json (kalimat Inggris = kunci).
 */
final class ApiResponse
{
    /** @param array<string, mixed>|null $meta */
    public static function success(mixed $data = null, string $message = 'OK', int $status = 200, ?array $meta = null): JsonResponse
    {
        $body = ['success' => true, 'message' => __($message)];

        if ($data !== null) {
            $body['data'] = $data instanceof JsonResource ? $data->resolve(request()) : $data;
        }

        if ($meta !== null) {
            $body['meta'] = $meta;
        }

        return new JsonResponse($body, $status);
    }

    /** @param class-string<JsonResource> $resource */
    public static function paginated(PaginatedResult $result, string $resource, string $message = 'Data retrieved.'): JsonResponse
    {
        return self::success($resource::collection($result->items), $message, meta: [
            'current_page' => $result->currentPage,
            'per_page' => $result->perPage,
            'last_page' => $result->lastPage,
            'total' => $result->total,
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $errors
     * @param  array<string, string>  $headers
     */
    public static function error(string $message, int $status, ?array $errors = null, array $headers = []): JsonResponse
    {
        $body = ['success' => false, 'message' => __($message)];

        if ($errors !== null) {
            $body['errors'] = $errors;
        }

        return new JsonResponse($body, $status, $headers);
    }
}
