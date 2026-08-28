<?php

use App\Support\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api/v1',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        /*
        | ── Legacy web stack ────────────────────────────────────────────────
        | Kept intact so the existing Blade application keeps working while the
        | React front end is rolled out module by module.
        */
        $middleware->validateCsrfTokens(except: [
            'api/customer/*',
            'api/accounts/master/*',
            'api/states-adding',
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\ApplySelectedDatabase::class,
            \App\Http\Middleware\CheckMenuAccess::class,
            \App\Http\Middleware\InjectResponsiveCss::class,
            \App\Http\Middleware\RunBackupAutomation::class,
        ]);

        /*
        | ── API stack (React front end) ─────────────────────────────────────
        | Order is load-bearing:
        |   ApiStatelessSession → array session driver (legacy controllers read $request->session())
        |   HandleCors          → browser preflight
        |   StartSession        → creates the in-memory session
        |   ApiAuthenticate     → bearer token → company database → user
        |   ApiPermissionGuard  → per-route permission + READONLY enforcement
        */
        $middleware->group('api', [
            \App\Http\Middleware\ApiStatelessSession::class,
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        $middleware->alias([
            'api.auth' => \App\Http\Middleware\ApiAuthenticate::class,
            'api.permission' => \App\Http\Middleware\ApiPermissionGuard::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        /*
        | Global API error handling (§29). Every failure leaves the API in the standard
        | envelope with an appropriate status code, and no stack trace escapes unless
        | APP_DEBUG is on.
        */
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson()
        );

        $exceptions->render(function (ValidationException $e, Request $request) {
            if (!$request->is('api/*')) {
                return null;
            }

            return ApiResponse::validationFailed($e->errors(), 'Validation failed');
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            return $request->is('api/*') ? ApiResponse::unauthorized() : null;
        });

        $exceptions->render(function (AuthorizationException $e, Request $request) {
            return $request->is('api/*') ? ApiResponse::forbidden($e->getMessage() ?: 'Access denied') : null;
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return $request->is('api/*') ? ApiResponse::notFound('Endpoint or record not found.') : null;
        });

        $exceptions->render(function (TooManyRequestsHttpException $e, Request $request) {
            return $request->is('api/*') ? ApiResponse::error('Too many requests. Please slow down.', 429) : null;
        });

        $exceptions->render(function (QueryException $e, Request $request) {
            if (!$request->is('api/*')) {
                return null;
            }

            // Never leak SQL, table names or connection details to a client.
            report($e);

            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'A database error occurred. The operation was rolled back.',
                500
            );
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if (!$request->is('api/*')) {
                return null;
            }

            if ($e instanceof HttpExceptionInterface) {
                return ApiResponse::error($e->getMessage() ?: 'Request failed', $e->getStatusCode());
            }

            report($e);

            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'An unexpected error occurred.',
                500
            );
        });
    })->create();
