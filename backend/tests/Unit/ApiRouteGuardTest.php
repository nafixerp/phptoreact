<?php

namespace Tests\Unit;

use App\Http\Middleware\ApiAuthenticate;
use App\Http\Middleware\ApiPermissionGuard;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as RouteFacade;
use Tests\TestCase;

/**
 * Backend authorization coverage (§114: "For each frontend action verify a backend
 * authorization check exists").
 *
 * These assertions are the reason a new endpoint cannot be added unprotected by accident:
 * the suite fails if any `/api/v1/` route is reachable without authentication, or is
 * authenticated but resolves to no permission and is not on the deliberate allow-list.
 */
class ApiRouteGuardTest extends TestCase
{
    /**
     * Routes intentionally reachable without a token: the login screen's bootstrap data
     * and the login endpoint itself.
     */
    private const PUBLIC_ROUTES = [
        'api/v1/auth/bootstrap',
        'api/v1/auth/login',
    ];

    /**
     * Authenticated routes that deliberately require no *permission*: session bootstrap
     * and the caller's own account. Each returns only data about the caller.
     */
    private const NO_PERMISSION_REQUIRED = [
        'api/v1/auth/me',
        'api/v1/auth/menu',
        'api/v1/auth/logout',
        'api/v1/auth/logout-all',
        'api/v1/auth/companies',
        'api/v1/auth/switch-company',
        'api/v1/auth/change-password',
        'api/v1/meta/config',
        'api/v1/meta/routes',
        'api/v1/masters/parties/types',

        // 122 reports share one path, so the route cannot declare a single permission.
        // Each report's own MDI_* code is enforced inside ReportController::authorize()
        // against the same `userd` grants; see test_every_catalogued_report_declares_a_permission().
        'api/v1/reports/{key}',
        'api/v1/reports/{key}/export',
    ];

    public function test_every_api_route_except_the_public_ones_requires_authentication(): void
    {
        $unauthenticated = [];

        foreach ($this->apiRoutes() as $route) {
            $uri = $route->uri();

            if (in_array($uri, self::PUBLIC_ROUTES, true)) {
                continue;
            }

            $middleware = $route->gatherMiddleware();
            $hasAuth = false;
            foreach ($middleware as $m) {
                if ($m === 'api.auth' || $m === ApiAuthenticate::class) {
                    $hasAuth = true;
                    break;
                }
            }

            if (!$hasAuth) {
                $unauthenticated[] = $route->methods()[0] . ' /' . $uri;
            }
        }

        $this->assertSame([], $unauthenticated, "These API routes are reachable without a bearer token:\n" . implode("\n", $unauthenticated));
    }

    /**
     * Every *first-class* REST route must resolve to a permission. These are the endpoints
     * this migration introduces, so there is no legacy behaviour to be faithful to — an
     * unguarded one is simply a mistake.
     */
    public function test_every_first_class_api_route_resolves_to_a_permission(): void
    {
        $unguarded = [];

        foreach ($this->apiRoutes() as $route) {
            $uri = $route->uri();

            if (str_starts_with($uri, 'api/v1/legacy/')) {
                continue;   // covered by the parity test below
            }

            if (in_array($uri, self::PUBLIC_ROUTES, true) || in_array($uri, self::NO_PERMISSION_REQUIRED, true)) {
                continue;
            }

            if ($this->resolvePermission($route) === null) {
                $unguarded[] = $route->methods()[0] . ' /' . $uri;
            }
        }

        $this->assertSame(
            [],
            $unguarded,
            "These API routes require a token but no permission. Either declare one with\n"
            . "->middleware('api.permission:MDI_...') or add the route to NO_PERMISSION_REQUIRED\n"
            . "with a reason:\n" . implode("\n", $unguarded)
        );
    }

    /**
     * Authorization parity for the mirrored legacy endpoints.
     *
     * `/api/v1/legacy/{path}` and the legacy web route `/api/{path}` hit the same
     * controller method, so they must require the same permission. If the API mount
     * resolved to something weaker — which it did before the `legacy/` prefix was stripped
     * in ApiPermissionGuard::asLegacyPath() — the React front end would be a way around
     * the web application's own access control.
     */
    public function test_mirrored_legacy_routes_require_the_same_permission_as_their_web_twin(): void
    {
        $mismatches = [];
        $guarded = 0;
        $open = 0;

        foreach ($this->apiRoutes() as $route) {
            $uri = $route->uri();
            if (!str_starts_with($uri, 'api/v1/legacy/')) {
                continue;
            }

            $method = $route->methods()[0];
            $suffix = substr($uri, strlen('api/v1/legacy/'));

            $apiPermission = $this->resolvePermission($route);

            // The web twin, exactly as routes/web.php mounts it.
            $webUri = preg_replace('/\{[^}]+\}/', '1', 'api/' . $suffix) ?? '';
            $webPermission = \App\Enums\Permission::matchPermissionForRequest(
                Request::create('/' . $webUri, $method)
            );

            if ($apiPermission !== $webPermission) {
                $mismatches[] = sprintf(
                    '%s /%s — API requires %s, web requires %s',
                    $method,
                    $uri,
                    $apiPermission ?? 'nothing',
                    $webPermission ?? 'nothing'
                );
            }

            $apiPermission === null ? $open++ : $guarded++;
        }

        $this->assertSame([], $mismatches, "Authorization differs between the API and web mounts:\n" . implode("\n", $mismatches));

        // Sanity: the great majority of mirrored endpoints are permission-gated. The
        // remainder are the shared lookup/helper endpoints enumerated in
        // docs/migration/06-PERMISSIONS.md §5, which are equally open in the web app.
        $this->assertGreaterThan(
            $open,
            $guarded,
            'Most mirrored legacy endpoints should be permission-gated; got '
            . $guarded . ' gated vs ' . $open . ' open.'
        );
    }

    public function test_permission_guard_is_registered_after_authentication_on_every_guarded_route(): void
    {
        foreach ($this->apiRoutes() as $route) {
            $middleware = $route->gatherMiddleware();

            $authIndex = null;
            $permIndex = null;
            foreach (array_values($middleware) as $i => $m) {
                if ($m === 'api.auth' || $m === ApiAuthenticate::class) {
                    $authIndex ??= $i;
                }
                if (is_string($m) && str_starts_with($m, 'api.permission')) {
                    $permIndex ??= $i;
                }
            }

            if ($authIndex === null || $permIndex === null) {
                continue;
            }

            $this->assertLessThan(
                $permIndex,
                $authIndex,
                'On /' . $route->uri() . ' the permission guard runs before authentication, '
                . 'so it would have no user to check.'
            );
        }
    }

    /** Declared permissions must exist in the catalogue — catches typos. */
    public function test_declared_permissions_exist_in_the_permission_catalogue(): void
    {
        $catalogue = \App\Enums\Permission::all();
        $unknown = [];

        foreach ($this->apiRoutes() as $route) {
            $declared = $this->declaredPermission($route);
            if ($declared !== null && !array_key_exists($declared, $catalogue)) {
                $unknown[] = $declared . ' (on /' . $route->uri() . ')';
            }
        }

        $this->assertSame([], $unknown, "Unknown permission codes declared on routes:\n" . implode("\n", array_unique($unknown)));
    }

    /**
     * The report proxy is exempt from the route-level permission check, so its own
     * authorization has to be verified separately: every catalogued report must name a
     * permission, and that permission must exist.
     */
    public function test_every_catalogued_report_declares_a_known_permission(): void
    {
        $catalogue = \App\Enums\Permission::all();
        $reports = (array) config('reports');

        $this->assertNotEmpty($reports, 'config/reports.php is empty — the report catalogue failed to load.');

        $missing = [];
        $unknown = [];

        foreach ($reports as $key => $report) {
            $permission = $report['permission'] ?? null;

            if ($permission === null || $permission === '') {
                $missing[] = $key;
                continue;
            }

            if (!array_key_exists($permission, $catalogue)) {
                $unknown[] = $key . ' → ' . $permission;
            }
        }

        $this->assertSame([], $missing, "Reports with no permission (they would be readable by any user):\n" . implode("\n", $missing));
        $this->assertSame([], $unknown, "Reports naming a permission that is not in the catalogue:\n" . implode("\n", $unknown));
    }

    /** Every catalogued report must point at a controller method that exists. */
    public function test_every_catalogued_report_points_at_a_real_controller_method(): void
    {
        $broken = [];

        foreach ((array) config('reports') as $key => $report) {
            $controller = $report['controller'] ?? '';
            $method = $report['method'] ?? 'index';

            if (!class_exists($controller) || !method_exists($controller, $method)) {
                $broken[] = $key . ' → ' . $controller . '@' . $method;
            }
        }

        $this->assertSame([], $broken, "Reports pointing at a missing controller or method:\n" . implode("\n", $broken));
    }

    /** @return list<Route> */
    private function apiRoutes(): array
    {
        $routes = [];
        foreach (RouteFacade::getRoutes() as $route) {
            if (str_starts_with($route->uri(), 'api/v1')) {
                $routes[] = $route;
            }
        }

        $this->assertNotEmpty($routes, 'No /api/v1 routes are registered — the route file failed to load.');

        return $routes;
    }

    private function declaredPermission(Route $route): ?string
    {
        foreach ($route->gatherMiddleware() as $m) {
            if (is_string($m) && str_starts_with($m, 'api.permission:')) {
                return strtoupper(trim(substr($m, strlen('api.permission:'))));
            }
        }

        return null;
    }

    private function resolvePermission(Route $route): ?string
    {
        $declared = $this->declaredPermission($route);
        if ($declared !== null) {
            return $declared;
        }

        // Substitute a placeholder for each route parameter so the matcher sees a real path.
        $uri = preg_replace('/\{[^}]+\}/', '1', $route->uri()) ?? $route->uri();
        $request = Request::create('/' . ltrim($uri, '/'), $route->methods()[0]);

        return ApiPermissionGuard::permissionFor($request);
    }
}
