<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adapter for reusing a legacy controller method from a REST endpoint.
 *
 * A handful of masters and every transaction screen carry hundreds of lines of
 * field-mapping, validation and posting rules that took years to settle. Re-implementing
 * them behind a nicer URL would be the single most likely way to introduce a silent
 * behavioural difference, which §58 and §108 of the migration brief forbid.
 *
 * So the REST layer *translates* — it maps modern field names onto the legacy input
 * names, calls the original method, and re-wraps its reply in the standard envelope.
 * There is exactly one implementation of the business rule, and it is the one that has
 * been running in production.
 *
 * The legacy method sees the real request object (same session, same user), so its own
 * authorization checks behave normally.
 */
trait CallsLegacyController
{
    /**
     * @param  class-string  $controller
     * @param  array<string, mixed>  $inputs   Legacy input names => values
     * @param  array<string, mixed>  $query    Legacy query-string names => values
     */
    protected function legacy(
        Request $request,
        string $controller,
        string $method,
        array $inputs = [],
        array $query = [],
    ): Response {
        $sub = $this->legacyRequest($request, $inputs, $query);

        return app()->call([app($controller), $method], ['request' => $sub]);
    }

    /**
     * Call a legacy method and normalise its reply into the API envelope.
     *
     * Legacy JSON replies come in three shapes, all of which are handled:
     *   {"success": bool, "message": ..., ...}   — the common one
     *   {"success": false, "error": "..."}       — the account/master endpoints
     *   {"ok": bool, ...}                        — newer endpoints
     *   a bare payload                           — reports and lookups
     */
    protected function legacyJson(
        Request $request,
        string $controller,
        string $method,
        array $inputs = [],
        array $query = [],
        string $successMessage = 'OK',
    ): JsonResponse {
        $response = $this->legacy($request, $controller, $method, $inputs, $query);

        $status = $response->getStatusCode();
        $body = json_decode((string) $response->getContent(), true);

        if (!is_array($body)) {
            return $status >= 400
                ? ApiResponse::error('The underlying operation failed.', $status)
                : ApiResponse::ok(null, $successMessage);
        }

        $ok = $body['success'] ?? $body['ok'] ?? ($status < 400);
        $message = (string) ($body['message'] ?? $body['error'] ?? ($ok ? $successMessage : 'Operation failed'));

        if (!$ok) {
            $errors = is_array($body['errors'] ?? null) ? $body['errors'] : [];

            return $status === 422 && $errors !== []
                ? ApiResponse::validationFailed($errors, $message)
                : ApiResponse::error($message, $status >= 400 ? $status : 422, $errors);
        }

        $data = $body['data'] ?? null;
        if ($data === null) {
            $data = $body;
            unset($data['success'], $data['ok'], $data['message'], $data['error']);
            if ($data === []) {
                $data = null;
            }
        }

        return ApiResponse::ok($data, $message, $status >= 400 ? 200 : $status);
    }

    /**
     * A duplicate of the current request carrying the legacy input names, with the
     * session, user resolver and route context preserved.
     */
    protected function legacyRequest(Request $request, array $inputs = [], array $query = []): Request
    {
        $sub = Request::create(
            $request->getSchemeAndHttpHost() . '/' . ltrim($request->path(), '/'),
            $request->getMethod(),
            array_merge($query, $inputs),
            $request->cookies->all(),
            $request->files->all(),
            $request->server->all(),
        );

        $sub->setLaravelSession($request->session());
        $sub->setUserResolver($request->getUserResolver());
        $sub->headers->replace($request->headers->all());

        return $sub;
    }
}
