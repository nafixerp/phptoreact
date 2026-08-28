<?php

namespace App\Http\Controllers\Api\Reports;

use App\Http\Controllers\Api\Concerns\CallsLegacyController;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

/**
 * Report proxy — turns any legacy Blade report into JSON without touching its query.
 *
 * The 157 report screens all follow the same shape: the controller builds its rows,
 * groupings, opening/closing balances and totals, then hands them to a Blade view. Those
 * queries encode years of settled formulae — control-level filters, sign conventions,
 * opening-balance carry-forward, the `TRIM()` joins the legacy keys require — and §93
 * of the brief is explicit that they must not be rewritten without understanding them.
 *
 * So instead of re-implementing them, this proxy calls the original controller method and
 * takes the data it was about to render:
 *
 *     $view = $legacyController->index($request);   // returns Illuminate\View\View
 *     $data = $view->getData();                     // exactly what Blade would receive
 *
 * The numbers React shows are therefore the *same numbers*, produced by the *same SQL*,
 * as the report the business already reconciles against. Report verification (§55)
 * reduces to comparing two renderings of one dataset.
 *
 * Each report is declared in `config/reports.php` with its controller, method, permission
 * and filter contract, so the catalogue is data rather than 157 near-identical methods.
 */
class ReportController extends Controller
{
    use CallsLegacyController;

    /** Catalogue of available reports, filtered to what the caller may see. */
    public function index(Request $request): JsonResponse
    {
        $granted = $request->user()?->isSuperuser() ? null : $request->user()?->permissionCodes();

        $out = [];
        foreach ((array) config('reports', []) as $key => $report) {
            $permission = $report['permission'] ?? null;
            if ($granted !== null && $permission !== null && !in_array(strtoupper($permission), $granted, true)) {
                continue;
            }

            $out[] = [
                'key' => $key,
                'title' => $report['title'] ?? $key,
                'group' => $report['group'] ?? 'Reports',
                'permission' => $permission,
                'filters' => $report['filters'] ?? [],
                'legacy_path' => $report['legacy_path'] ?? null,
                'endpoint' => '/api/v1/reports/' . $key,
            ];
        }

        usort($out, fn ($a, $b) => [$a['group'], $a['title']] <=> [$b['group'], $b['title']]);

        return ApiResponse::ok($out, 'Report catalogue');
    }

    /** Run one report and return the data its Blade view would have rendered. */
    public function show(Request $request, string $key): JsonResponse
    {
        $report = config('reports.' . $key);
        if (!is_array($report)) {
            return ApiResponse::notFound('Unknown report "' . $key . '".');
        }

        // Report authorization (§87). The route cannot declare a single permission —
        // there are 122 reports behind one path — so it is enforced here, per report,
        // against the same `userd` grants the middleware reads.
        if (($denied = $this->authorize($request, $report)) !== null) {
            return $denied;
        }

        // Filters arrive with modern names; the legacy controllers read their own.
        $query = $request->query();
        foreach ($report['query_map'] ?? [] as $modern => $legacyName) {
            if ($request->query($modern) !== null) {
                $query[$legacyName] = $request->query($modern);
            }
        }
        foreach ($report['query_defaults'] ?? [] as $name => $value) {
            $query[$name] = $query[$name] ?? $value;
        }

        $sub = $this->legacyRequest($request, [], $query);

        try {
            $result = app()->call([app($report['controller']), $report['method'] ?? 'index'], ['request' => $sub]);
        } catch (Throwable $e) {
            report($e);

            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'The report could not be produced.',
                500
            );
        }

        if ($result instanceof RedirectResponse) {
            // The legacy controllers redirect to /login when the session is missing. Under
            // token auth the session is always primed, so this means an access refusal.
            return ApiResponse::forbidden('The report refused the request. Check the report permission.');
        }

        if ($result instanceof View) {
            return ApiResponse::ok([
                'report' => ['key' => $key, 'title' => $report['title'] ?? $key],
                'filters' => $this->echoFilters($report, $query),
                'result' => $this->serialise($result->getData()),
            ], $report['title'] ?? 'Report');
        }

        if ($result instanceof JsonResponse) {
            $body = json_decode((string) $result->getContent(), true);

            return ApiResponse::ok([
                'report' => ['key' => $key, 'title' => $report['title'] ?? $key],
                'filters' => $this->echoFilters($report, $query),
                'result' => $body,
            ], $report['title'] ?? 'Report');
        }

        return ApiResponse::error('The report returned an unexpected response type.', 500);
    }

    /**
     * Same data, as a CSV download (§22).
     *
     * The caller names the collection inside the report payload to export and, optionally,
     * the columns; otherwise the first list-of-rows found is exported with its own keys as
     * headers. Export is permission-checked exactly like the report itself (§88), because
     * it runs through the same route and the same guard.
     */
    public function export(Request $request, string $key)
    {
        $report = config('reports.' . $key);
        if (!is_array($report)) {
            return ApiResponse::notFound('Unknown report "' . $key . '".');
        }

        // Export authorization (§88): an export is never a way around a report permission.
        if (($denied = $this->authorize($request, $report)) !== null) {
            return $denied;
        }

        $json = $this->show($request, $key);
        $body = json_decode((string) $json->getContent(), true);

        if (($body['success'] ?? false) !== true) {
            return $json;
        }

        $result = $body['data']['result'] ?? [];
        $collection = trim((string) $request->query('collection', $report['export_collection'] ?? ''));
        $rows = $this->pickRows($result, $collection);

        if ($rows === []) {
            return ApiResponse::error('The report produced no rows to export.', 422);
        }

        $filename = ($report['export_filename'] ?? $key) . '-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");           // BOM, so Excel reads UTF-8 correctly
            fputcsv($out, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($out, array_map(
                    fn ($v) => is_scalar($v) || $v === null ? $v : json_encode($v),
                    $row
                ));
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /* ── internals ──────────────────────────────────────────────────────── */

    /**
     * Enforce a report's own permission. Returns a 403 response when the caller lacks it,
     * or null when access is allowed.
     */
    private function authorize(Request $request, array $report): ?JsonResponse
    {
        $permission = $report['permission'] ?? null;
        if ($permission === null || $permission === '') {
            return null;
        }

        $user = $request->user();
        if ($user === null) {
            return ApiResponse::unauthorized();
        }

        if ($user->isSuperuser()) {
            return null;
        }

        // Same fallback as the middleware: with no `userd` table there is nothing to
        // check against and the legacy application grants full access.
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('userd')) {
                return null;
            }
        } catch (Throwable) {
            return null;
        }

        if (in_array(strtoupper($permission), $user->permissionCodes(), true)) {
            return null;
        }

        return ApiResponse::forbidden('Access denied: you do not have the "' . $permission . '" permission.');
    }

    private function echoFilters(array $report, array $query): array
    {
        $out = [];
        foreach ($report['filters'] ?? [] as $filter) {
            $name = $filter['name'] ?? null;
            if ($name === null) {
                continue;
            }
            $legacyName = $report['query_map'][$name] ?? $name;
            $out[$name] = $query[$legacyName] ?? $query[$name] ?? null;
        }

        return $out;
    }

    /**
     * Blade view data → JSON-safe structures.
     *
     * View data holds Eloquent collections, stdClass rows from the query builder, Carbon
     * dates and occasionally a closure or a view instance. Anything not serialisable is
     * dropped rather than allowed to break the response.
     */
    private function serialise(mixed $value, int $depth = 0): mixed
    {
        if ($depth > 8) {
            return null;
        }

        if ($value === null || is_scalar($value)) {
            return $value;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        if ($value instanceof Arrayable) {
            return $this->serialise($value->toArray(), $depth + 1);
        }

        if (is_array($value)) {
            $out = [];
            foreach ($value as $k => $v) {
                $s = $this->serialise($v, $depth + 1);
                if ($s !== null || $v === null) {
                    $out[$k] = $s;
                }
            }

            return $out;
        }

        if ($value instanceof \stdClass) {
            return $this->serialise((array) $value, $depth + 1);
        }

        if (is_object($value) && method_exists($value, 'toArray')) {
            return $this->serialise($value->toArray(), $depth + 1);
        }

        if (is_object($value) && method_exists($value, '__toString')) {
            return (string) $value;
        }

        return null;    // closures, view instances, resources
    }

    /** @return list<array<string, mixed>> */
    private function pickRows(mixed $result, string $collection): array
    {
        if (!is_array($result)) {
            return [];
        }

        if ($collection !== '' && isset($result[$collection]) && is_array($result[$collection])) {
            return $this->normaliseRows($result[$collection]);
        }

        foreach ($result as $value) {
            if (!is_array($value) || $value === []) {
                continue;
            }
            $rows = $this->normaliseRows($value);
            if ($rows !== []) {
                return $rows;
            }
        }

        return [];
    }

    /** @return list<array<string, mixed>> */
    private function normaliseRows(array $value): array
    {
        $rows = [];
        foreach ($value as $row) {
            if (is_array($row) && $row !== [] && !array_is_list($row)) {
                $rows[] = $row;
            }
        }

        return $rows;
    }
}
