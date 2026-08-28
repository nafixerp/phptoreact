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
 * The required permission is resolved in two ways:
 *
 *  1. **Declared on the route** — `->middleware('api.permission:MDI_GROUPS')`. Used by the
 *     first-class REST resources, whose paths (`masters/item-groups`) deliberately differ
 *     from the legacy web paths (`groups`) and so cannot be matched by pattern.
 *  2. **Resolved by the legacy matcher** — {@see Permission::matchPermissionForRequest()},
 *     the *same* function the web middleware uses. This covers every route under
 *     `/api/v1/legacy/`, so those endpoints are guarded identically in both systems.
 *
 * A route that declares nothing and matches nothing is open to any authenticated user;
 * `ApiPermissionCoverageTest` asserts that the only such routes are the ones listed in
 * {@see self::ALWAYS_ALLOWED}, so a new endpoint cannot be added unguarded by accident.
 *
 * Hiding a button in React is presentation only — this guard is what protects the data.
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

    public function handle(Request $request, Closure $next, ?string $permission = null): Response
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

        $required = $permission !== null && $permission !== ''
            ? strtoupper(trim($permission))
            : Permission::matchPermissionForRequest($this->legacyRequest($request));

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
     * Resolve the permission a request would require, without enforcing it. Used by the
     * coverage test and by `GET /api/v1/meta/routes`.
     */
    public static function permissionFor(Request $request, ?string $declared = null): ?string
    {
        if ($declared !== null && $declared !== '') {
            return strtoupper(trim($declared));
        }

        return Permission::matchPermissionForRequest(self::asLegacyPath($request));
    }

    /**
     * Rewrite an API path into the exact legacy path the matcher was written against.
     *
     *   api/v1/legacy/sales-bill/get  →  api/sales-bill/get   (the web twin, verbatim)
     *   api/v1/reports/day-book       →  reports/day-book
     *
     * Keeping the `api/` prefix on the mirrored routes is load-bearing. Five permission
     * groups are declared *only* as `api/...` patterns — `api/whatsapp*`, `api/gstr*`,
     * `api/payroll*`, `api/branch*`, `api/scale*` — with no bare equivalent. Strip the
     * prefix and those endpoints silently resolve to no permission, which would make the
     * React front end a way around the web application's own access control.
     * `ApiRouteGuardTest::test_mirrored_legacy_routes_require_the_same_permission_as_their_web_twin()`
     * fails if this drifts.
     */
    private static function asLegacyPath(Request $request): Request
    {
        $path = trim($request->path(), '/');
        $path = preg_replace('#^api/v1/legacy/#i', 'api/', $path) ?? $path;
        $path = preg_replace('#^api/v1/#i', '', $path) ?? $path;

        $clone = Request::create('/' . ltrim($path, '/'), $request->method(), $request->query());
        $clone->merge($request->all());

        return $clone;
    }

    /** @see self::asLegacyPath() */
    private function legacyRequest(Request $request): Request
    {
        return self::asLegacyPath($request);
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
