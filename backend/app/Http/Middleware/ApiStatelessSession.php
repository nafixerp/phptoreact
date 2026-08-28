<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The API is stateless, but 220 legacy controllers read their context (`user_code`,
 * `gilevel`, `selected_database`, `readonly`) from `$request->session()`.
 *
 * Rather than rewriting all of them — which would risk changing behaviour — the session
 * is switched to the in-memory `array` driver for API requests. {@see ApiAuthenticate}
 * primes it from the bearer token, the controllers read it exactly as before, and nothing
 * is written to disk, to the database or to a cookie.
 */
class ApiStatelessSession
{
    public function handle(Request $request, Closure $next): Response
    {
        config([
            'session.driver' => 'array',
            'session.expire_on_close' => true,
        ]);

        return $next($request);
    }
}
