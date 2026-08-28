<?php

namespace App\Http\Middleware;

use App\Enums\Permission;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Backend authorization for every API route (§9, §114 of the migration brief).
 *
 * The required permission is resolved by the *same* {@see Permission::matchPermissionForRequest()}
 * the web middleware uses, so a route's permission is identical in both systems. Hiding a button in
 * React is presentation only — this guard is what actually protects the data.
 *
 * It also enforces the legacy `READONLY` grant: a read-only user may not issue a write verb.
 */
class ApiPermissionGuard
{
    /** Verbs that mutate state. */
    private const WRITE_VERBS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    /**
     * Endpoints every authenticated user may reach: session bootstrap and shared lookups.
     * Each is read-only and returns no financial figures on its own.
     */
    private const ALWAYS_ALLOWED = [
        'api/v1/auth/me',
        'api/v1/auth/menu',
        'api/v1/auth/logout',
        'api/v1/auth/companies',
        'api/v1/auth/change-password',
        'api/v1/meta/config',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $path = trim($request->path(), '/');
        $user = $request->user();

        if ($user === null) {
            return ApiResponse::unauthorized();
        }

        // Read-only users may read anything they are granted, but may never write.
        if (in_array($request->method(), self::WRITE_VERBS, true) && $this->isReadonly($request)) {
            return ApiResponse::forbidden('Your account is read-only. Write operations are not permitted.');
        }

        if (in_array($path, self::ALWAYS_ALLOWED, true)) {
            return $next($request);
        }

        if ($user->isSuperuser()) {
            return $next($request);
        }

        // Legacy fallback: with no `userd` table there is nothing to check against, and the
        // web middleware grants full access. The API matches that rather than locking everyone out.
        try {
            if (!Schema::hasTable('userd')) {
                return $next($request);
            }
        } catch (Throwable) {
            return $next($request);
        }

        $required = Permission::matchPermissionForRequest($this->legacyRequest($request));
        if ($required === null) {
            return $next($request);
        }

        $granted = $this->grantedPermissions($request);
        if ($this->allows($required, $granted)) {
            return $next($request);
        }

        return ApiResponse::forbidden('Access denied: you do not have the "' . $required . '" permission.');
    }

    /**
     * `Permission::matchPermissionForRequest()` matches against legacy web paths
     * (`sales-bill/...`, `api/customer/...`). API routes carry a `/api/v1/` prefix,
     * so a request with the legacy-shaped path is handed to the matcher.
     */
    private function legacyRequest(Request $request): Request
    {
        $path = preg_replace('#^api/v1/#i', '', trim($request->path(), '/')) ?? '';

        $clone = Request::create('/' . ltrim($path, '/'), $request->method(), $request->query());
        $clone->merge($request->all());

        return $clone;
    }

    /** @return list<string> */
    private function grantedPermissions(Request $request): array
    {
        $code = strtoupper(trim((string) $request->user()?->code));

        try {
            return DB::table('userd')
                ->whereRaw('UPPER(TRIM(code)) = ?', [$code])
                ->pluck('menuitem')
                ->map(fn ($v) => strtoupper(trim((string) $v)))
                ->values()
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    private function isReadonly(Request $request): bool
    {
        $token = $request->user()?->currentAccessToken();
        if ($token !== null && isset($token->readonly)) {
            return (bool) $token->readonly;
        }

        return in_array('READONLY', $this->grantedPermissions($request), true);
    }

    /** @param list<string> $granted */
    private function allows(string $required, array $granted): bool
    {
        if (in_array($required, $granted, true)) {
            return true;
        }

        // Aliases carried over verbatim from CheckMenuAccess.
        $aliases = [
            'MDI_COMPANY_SELECT' => ['COMPANYSELECT', 'COMPANY_SELECT', 'MDI_COMPANYSELECT'],
        ];

        foreach ($aliases[$required] ?? [] as $alias) {
            if (in_array($alias, $granted, true)) {
                return true;
            }
        }

        return false;
    }
}
