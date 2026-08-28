<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Duplicate-submission protection for financial postings (§64).
 *
 * A double-clicked Save, a retried request after a timeout, or a flaky connection can all
 * post the same voucher twice. The React client disables the button while a save is in
 * flight, but that only covers one of those cases — the guarantee has to be server-side.
 *
 * A client sends `X-Idempotency-Key` (a UUID it generates once per form submission). The
 * first request to arrive with that key runs; any repeat within the retention window gets
 * the first request's response back verbatim, without touching the ledger.
 *
 * A key is claimed *before* the operation runs and released if the operation throws, so a
 * genuine failure can be retried while a success cannot be duplicated.
 */
final class Idempotency
{
    private const TTL_SECONDS = 900;      // 15 minutes — long enough for any retry
    private const LOCK_SECONDS = 120;     // in-flight guard

    /**
     * @param  callable(): JsonResponse  $operation
     */
    public static function run(string $key, ?string $userCode, callable $operation): JsonResponse
    {
        $key = trim($key);
        if ($key === '') {
            return $operation();       // no key supplied — nothing to deduplicate against
        }

        $cacheKey = self::cacheKey($key, $userCode);

        $stored = self::read($cacheKey);
        if ($stored !== null) {
            if (($stored['state'] ?? '') === 'in_flight') {
                return ApiResponse::error(
                    'An identical request is already being processed. Please wait for it to finish.',
                    409
                );
            }

            return response()->json($stored['body'], (int) ($stored['status'] ?? 200))
                ->header('Idempotent-Replay', 'true');
        }

        if (!self::claim($cacheKey)) {
            return ApiResponse::error(
                'An identical request is already being processed. Please wait for it to finish.',
                409
            );
        }

        try {
            $response = $operation();
        } catch (Throwable $e) {
            self::release($cacheKey);   // a failure must stay retryable
            throw $e;
        }

        // Only a success is replayable: a validation failure should be re-submittable
        // once the user fixes the form.
        if ($response->getStatusCode() < 400) {
            self::store($cacheKey, $response);
        } else {
            self::release($cacheKey);
        }

        return $response;
    }

    private static function cacheKey(string $key, ?string $userCode): string
    {
        return 'idem:' . sha1(trim((string) $userCode) . '|' . CompanyDatabase::current() . '|' . $key);
    }

    private static function read(string $cacheKey): ?array
    {
        try {
            $v = Cache::get($cacheKey);
        } catch (Throwable) {
            return null;                // cache unavailable — fall through and just run
        }

        return is_array($v) ? $v : null;
    }

    private static function claim(string $cacheKey): bool
    {
        try {
            return Cache::add($cacheKey, ['state' => 'in_flight'], self::LOCK_SECONDS);
        } catch (Throwable) {
            return true;
        }
    }

    private static function store(string $cacheKey, JsonResponse $response): void
    {
        try {
            Cache::put($cacheKey, [
                'state' => 'done',
                'status' => $response->getStatusCode(),
                'body' => json_decode((string) $response->getContent(), true),
            ], self::TTL_SECONDS);
        } catch (Throwable) {
            // Losing the record only costs deduplication, never correctness.
        }
    }

    private static function release(string $cacheKey): void
    {
        try {
            Cache::forget($cacheKey);
        } catch (Throwable) {
        }
    }
}
