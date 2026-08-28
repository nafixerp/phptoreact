<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\Api\Concerns\ListsLegacyRecords;
use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Support\ApiResponse;
use App\Support\Legacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Shared behaviour for the code/name master screens.
 *
 * Every subclass declares the *actual* rules lifted from its legacy controller —
 * columns, validation, defaults, and the referential guards that block a delete.
 * Nothing here invents behaviour; the base class only supplies the plumbing that was
 * duplicated across those controllers (mode handling, duplicate checks, audit writes,
 * pagination) so it is implemented once and identically.
 *
 * REST shape (§38, §69):
 *   GET    /            list      — search, sort, paginate
 *   GET    /{code}      show
 *   POST   /            create
 *   PUT    /{code}      update    — a full replace: fields the caller omits fall back to
 *                                   their declared default, exactly as the legacy form
 *                                   posts every field on save
 *   DELETE /{code}      delete    — refused when a referential guard matches
 *   GET    /options     lightweight list for dropdowns
 */
abstract class LegacyMasterController extends Controller
{
    use ListsLegacyRecords;

    public function __construct(protected AuditLogger $audit)
    {
    }

    /** Physical table name. */
    abstract protected function table(): string;

    /** Primary key column. */
    abstract protected function keyColumn(): string;

    /** Human name used in messages and the audit trail. */
    abstract protected function label(): string;

    /**
     * Columns returned by the list endpoint.
     *
     * @return list<string>
     */
    abstract protected function listColumns(): array;

    /**
     * Laravel validation rules for create/update. `$code` is null on create.
     *
     * @return array<string, mixed>
     */
    abstract protected function rules(Request $request, ?string $code): array;

    /**
     * Validated input → the exact column/value map to write. This is where legacy
     * defaults, `Y`/`N` flags and enum clamping belong.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    abstract protected function payload(array $data, Request $request): array;

    /** @return list<string> Columns the list search runs across. */
    protected function searchColumns(): array
    {
        return [$this->keyColumn(), 'name'];
    }

    /** @return array<string, string> Public sort name => SQL expression. */
    protected function sortable(): array
    {
        return ['code' => $this->keyColumn(), 'name' => 'name'];
    }

    protected function defaultSort(): string
    {
        return 'name';
    }

    /**
     * Referential guards that block a delete. Each entry becomes a targeted COUNT(*).
     *
     * @return list<array{table: string, column: string, message: string}>
     */
    protected function deleteGuards(): array
    {
        return [];
    }

    /** Two-letter `delpart.ttype` for this module (legacy audit compatibility). */
    protected function auditType(): string
    {
        return 'R';
    }

    /** Shape a row for the API. Override to trim/cast legacy columns. */
    protected function transform(object $row): array
    {
        $out = [];
        foreach ((array) $row as $k => $v) {
            $out[$k] = is_string($v) ? trim($v) : $v;
        }

        return $out;
    }

    /* ── endpoints ──────────────────────────────────────────────────────── */

    public function index(Request $request): JsonResponse
    {
        if (!$this->hasTable($this->table())) {
            return $this->tableMissing();
        }

        $query = DB::table($this->table())->select($this->listColumns());
        $this->applySearch($query, (string) $request->query('search', ''), $this->searchColumns());
        $this->applyIndexFilters($query, $request);
        $this->applySort($query, $request, $this->sortable(), $this->defaultSort());

        $page = $this->fetchPage($query, $request);

        return ApiResponse::page(
            $page['rows']->map(fn ($r) => $this->transform($r))->all(),
            $page['total'],
            $page['page'],
            $page['per_page'],
            $this->label() . ' list'
        );
    }

    public function show(Request $request, string $code): JsonResponse
    {
        if (!$this->hasTable($this->table())) {
            return $this->tableMissing();
        }

        $row = $this->findRow($code);
        if ($row === null) {
            return ApiResponse::notFound($this->label() . ' "' . $code . '" not found.');
        }

        return ApiResponse::ok($this->transform($row));
    }

    public function store(Request $request): JsonResponse
    {
        if (!$this->hasTable($this->table())) {
            return $this->tableMissing();
        }

        $data = $request->validate($this->rules($request, null));
        $code = Legacy::key($data[$this->keyColumn()] ?? $request->input('code', ''));

        if ($code === '') {
            throw ValidationException::withMessages([$this->keyColumn() => ['Code is required.']]);
        }

        if ($this->findRow($code) !== null) {
            throw ValidationException::withMessages([
                $this->keyColumn() => [$this->label() . ' code "' . $code . '" already exists.'],
            ]);
        }

        $payload = $this->payload($data, $request);
        $payload[$this->keyColumn()] = $code;
        $this->clampToColumnLengths($this->table(), $payload, array_keys($payload));

        DB::transaction(function () use ($payload): void {
            DB::table($this->table())->insert($payload);
        });

        $this->audit->record(
            request: $request,
            module: $this->label(),
            action: 'create',
            table: $this->table(),
            recordKey: $code,
            new: $payload,
            legacyUtype: 'A',
            legacyTtype: $this->auditType(),
        );

        return ApiResponse::created($this->transform($this->findRow($code)), $this->label() . ' added successfully.');
    }

    public function update(Request $request, string $code): JsonResponse
    {
        if (!$this->hasTable($this->table())) {
            return $this->tableMissing();
        }

        $code = Legacy::key($code);
        $existing = $this->findRow($code);
        if ($existing === null) {
            return ApiResponse::notFound($this->label() . ' "' . $code . '" not found.');
        }

        $data = $request->validate($this->rules($request, $code));
        $payload = $this->payload($data, $request);
        unset($payload[$this->keyColumn()]);   // the key is never rewritten by an update
        $this->clampToColumnLengths($this->table(), $payload, array_keys($payload));

        DB::transaction(function () use ($code, $payload): void {
            DB::table($this->table())
                ->whereRaw(Legacy::keyMatch($this->keyColumn()), [$code])
                ->update($payload);
        });

        $diff = AuditLogger::diff((array) $existing, $payload);
        $this->audit->record(
            request: $request,
            module: $this->label(),
            action: 'update',
            table: $this->table(),
            recordKey: $code,
            old: $diff['old'],
            new: $diff['new'],
            legacyUtype: 'E',
            legacyTtype: $this->auditType(),
        );

        return ApiResponse::ok($this->transform($this->findRow($code)), $this->label() . ' updated successfully.');
    }

    public function destroy(Request $request, string $code): JsonResponse
    {
        if (!$this->hasTable($this->table())) {
            return $this->tableMissing();
        }

        $code = Legacy::key($code);
        $existing = $this->findRow($code);
        if ($existing === null) {
            return ApiResponse::notFound($this->label() . ' "' . $code . '" not found.');
        }

        // Referential integrity is enforced here because the schema declares no foreign
        // keys — exactly as the legacy controllers do (see 08-ER-RELATIONSHIPS.md §7).
        foreach ($this->deleteGuards() as $guard) {
            if (!$this->hasTable($guard['table'])) {
                continue;
            }

            $count = (int) DB::table($guard['table'])
                ->whereRaw(Legacy::keyMatch($guard['column']), [$code])
                ->count();

            if ($count > 0) {
                return ApiResponse::error(
                    $guard['message'] . ' (' . number_format($count) . ' dependent record' . ($count === 1 ? '' : 's') . ')',
                    409
                );
            }
        }

        DB::transaction(function () use ($code): void {
            DB::table($this->table())
                ->whereRaw(Legacy::keyMatch($this->keyColumn()), [$code])
                ->delete();
        });

        $this->audit->record(
            request: $request,
            module: $this->label(),
            action: 'delete',
            table: $this->table(),
            recordKey: $code,
            old: (array) $existing,
            legacyUtype: 'D',
            legacyTtype: $this->auditType(),
        );

        return ApiResponse::ok(null, $this->label() . ' deleted successfully.');
    }

    /** Lightweight list for dropdowns and autocomplete (§97 — always capped). */
    public function options(Request $request): JsonResponse
    {
        if (!$this->hasTable($this->table())) {
            return ApiResponse::ok([]);
        }

        $limit = max(1, min(100, (int) $request->query('limit', 50)));
        $query = DB::table($this->table())
            ->selectRaw("TRIM({$this->keyColumn()}) as code, TRIM(COALESCE(name, '')) as name");

        $this->applySearch($query, (string) $request->query('q', ''), $this->searchColumns());
        $this->applyIndexFilters($query, $request);

        return ApiResponse::ok(
            $query->orderBy('name')->limit($limit)->get()->all()
        );
    }

    /* ── helpers ────────────────────────────────────────────────────────── */

    /** Extra filters applied to both `index` and `options`. Override as needed. */
    protected function applyIndexFilters($query, Request $request): void
    {
    }

    protected function findRow(string $code): ?object
    {
        return DB::table($this->table())
            ->whereRaw(Legacy::keyMatch($this->keyColumn()), [Legacy::key($code)])
            ->first();
    }

    protected function tableMissing(): JsonResponse
    {
        return ApiResponse::error(
            'Table `' . $this->table() . '` does not exist in this company database.',
            503
        );
    }
}
