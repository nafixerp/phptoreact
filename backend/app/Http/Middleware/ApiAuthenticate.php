<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use App\Models\LegacyUser;
use App\Support\ApiResponse;
use App\Support\CompanyDatabase;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Stateless bearer-token authentication for the API.
 *
 * Ordering matters and is the reason this is hand-written rather than `auth:sanctum`:
 *
 *   1. The token is read from `mysql_primary` — a connection that is never re-pointed.
 *   2. The company database recorded on the token is applied to the `mysql` connection.
 *   3. Only then is the user row resolved, because `userm` lives *inside* each company
 *      database. Resolving the user before the switch would read the wrong company's users.
 *
 * The token — not the request — decides which company's data is visible (audit finding R4).
 */
class ApiAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $this->bearerToken($request);
        if ($bearer === null) {
            return ApiResponse::unauthorized('Missing bearer token.');
        }

        $token = ApiToken::resolve($bearer);
        if ($token === null) {
            return ApiResponse::unauthorized('Invalid or expired token.');
        }

        // 2 — point the working connection at the company database on the token.
        CompanyDatabase::use((string) ($token->company_db ?? ''));

        // 3 — resolve the user from that database.
        $user = LegacyUser::findByCode((string) $token->tokenable_id);
        if ($user === null) {
            return ApiResponse::unauthorized('The user on this token no longer exists.');
        }

        $token->forceFill(['last_used_at' => now()])->saveQuietly();
        $user->withAccessToken($token);

        $request->setUserResolver(fn () => $user);

        // Legacy controllers read their context from the session. The API is stateless, so
        // the array-driver session is primed per request and discarded at the end of it.
        $level = max(1, (int) $token->control_level);
        $request->session()->put([
            'user_code' => trim((string) $user->code),
            'user_name' => trim((string) $user->name),
            'gsuserid' => trim((string) $user->code),
            'gsusername' => trim((string) $user->name),
            'gilevel' => $level,
            'user_level' => $level,
            'rlevel' => $level,
            'control' => $level,
            'dbcontrol' => $level,
            'selected_database' => (string) DB::connection('mysql')->getDatabaseName(),
            'readonly' => $token->readonly ? 'Y' : 'N',
        ]);

        return $next($request);
    }

    private function bearerToken(Request $request): ?string
    {
        $header = trim((string) $request->header('Authorization', ''));
        if ($header !== '' && preg_match('/^Bearer\s+(.+)$/i', $header, $m) === 1) {
            return trim($m[1]);
        }

        return null;
    }
}
