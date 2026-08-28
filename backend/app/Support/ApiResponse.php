<?php

namespace App\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

/**
 * The single place the API response envelope is defined (§39 of the migration brief).
 *
 * Success:
 *   { "success": true,  "message": "...", "data": {...} }
 * Paginated:
 *   { "success": true,  "message": "...", "data": [...], "meta": {...} }
 * Failure:
 *   { "success": false, "message": "...", "errors": { "field": ["..."] } }
 */
final class ApiResponse
{
    public static function ok(mixed $data = null, string $message = 'OK', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    public static function created(mixed $data = null, string $message = 'Saved successfully'): JsonResponse
    {
        return self::ok($data, $message, 201);
    }

    /** Wraps a LengthAwarePaginator into the `{ data, meta }` shape from §98. */
    public static function paginated(LengthAwarePaginator $p, string $message = 'OK'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $p->items(),
            'meta' => [
                'current_page' => $p->currentPage(),
                'last_page' => $p->lastPage(),
                'per_page' => $p->perPage(),
                'total' => $p->total(),
                'from' => $p->firstItem(),
                'to' => $p->lastItem(),
            ],
        ]);
    }

    /**
     * Paginate an already-counted result set that was produced by hand-written SQL
     * (the legacy reports build their own LIMIT/OFFSET queries).
     *
     * @param  iterable<mixed>  $rows
     */
    public static function page(iterable $rows, int $total, int $page, int $perPage, string $message = 'OK', array $extra = []): JsonResponse
    {
        $lastPage = $perPage > 0 ? (int) max(1, (int) ceil($total / $perPage)) : 1;
        $rows = $rows instanceof \Traversable ? iterator_to_array($rows) : (array) $rows;
        $count = count($rows);

        return response()->json(array_merge([
            'success' => true,
            'message' => $message,
            'data' => array_values($rows),
            'meta' => [
                'current_page' => $page,
                'last_page' => $lastPage,
                'per_page' => $perPage,
                'total' => $total,
                'from' => $count > 0 ? (($page - 1) * $perPage) + 1 : null,
                'to' => $count > 0 ? (($page - 1) * $perPage) + $count : null,
            ],
        ], $extra));
    }

    /** @param array<string, list<string>> $errors */
    public static function validationFailed(array $errors, string $message = 'Validation failed'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], 422);
    }

    public static function error(string $message, int $status = 400, array $errors = []): JsonResponse
    {
        $body = ['success' => false, 'message' => $message];
        if ($errors !== []) {
            $body['errors'] = $errors;
        }

        return response()->json($body, $status);
    }

    public static function unauthorized(string $message = 'Authentication required'): JsonResponse
    {
        return self::error($message, 401);
    }

    public static function forbidden(string $message = 'Access denied'): JsonResponse
    {
        return self::error($message, 403);
    }

    public static function notFound(string $message = 'Not found'): JsonResponse
    {
        return self::error($message, 404);
    }
}
