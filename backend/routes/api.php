<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes  —  prefix: /api/v1
|--------------------------------------------------------------------------
|
| Consumed by the React front end in ../frontend.
|
| Every route below the `api.auth` middleware is additionally checked by
| `api.permission`, which resolves the required permission through the very same
| App\Enums\Permission matcher the legacy web middleware uses. Backend authorization
| is therefore never weaker than the old application's (§9, §114).
|
*/

/* ── Public ─────────────────────────────────────────────────────────────── */
Route::prefix('auth')->group(function (): void {
    Route::get('/bootstrap', [AuthController::class, 'bootstrap']);
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

/* ── Authenticated ──────────────────────────────────────────────────────── */
Route::middleware(['api.auth', 'api.permission'])->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/menu', [AuthController::class, 'menu']);
        Route::get('/companies', [AuthController::class, 'companies']);
        Route::post('/switch-company', [AuthController::class, 'switchCompany']);
        Route::post('/change-password', [AuthController::class, 'changePassword'])->middleware('throttle:6,1');
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    });
});
