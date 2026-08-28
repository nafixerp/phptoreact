<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\Api\Concerns\CallsLegacyController;
use App\Http\Controllers\Api\Concerns\ListsLegacyRecords;
use App\Http\Controllers\Controller;
use App\Http\Controllers\NativeCustomerController;
use App\Support\ApiResponse;
use App\Support\Legacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Party master — one table, seven separately-permissioned screens.
 *
 * `clients.ctype` discriminates the role, and `App\Enums\Permission` maps each to its own
 * permission code, so `/api/v1/masters/parties/{type}` resolves to a different permission
 * per `{type}` through exactly the same matcher the web middleware uses:
 *
 *   C → MDI_CUSTOMER          S → MDI_SUPPLIER_MASTER    G → MDI_GOLDSMITH_MASTER
 *   R → MDI_REFINER_MASTER    J → MDI_JEWELLERY_MASTER   D → MDI_DEPOSITOR_MASTER
 *   F → MDI_STAFF_MASTER
 *
 * Writes delegate to {@see NativeCustomerController}, which owns the rules that must not
 * be duplicated:
 *   • codes are reserved from `generals.CPREFIX`/`SPREFIX` + `generali.CLASTNO`/`SLASTNO`;
 *   • a ledger account is created in `accountm` with the same code, inside the same
 *     transaction as the `clients` row;
 *   • `clientsgs`, `clients_advanced` and `clientspict` are upserted alongside;
 *   • a rename is refused once the code has linked transactions;
 *   • customers and depositors must have a phone or mobile number; suppliers and staff
 *     need not;
 *   • depositors are stored as `ctype = 'C'` with `grp = 'DEP'` — a quirk that is
 *     preserved rather than corrected (§59);
 *   • customer/supplier saves queue a secondary-database sync when the user is allowed.
 */
class PartyController extends Controller
{
    use CallsLegacyController;
    use ListsLegacyRecords;

    public function types(): JsonResponse
    {
        return ApiResponse::ok(Legacy::partyTypes());
    }

    public function index(Request $request, string $type): JsonResponse
    {
        $type = $this->assertType($type);

        if (!$this->hasTable('clients')) {
            return ApiResponse::error('Table `clients` does not exist in this company database.', 503);
        }

        $columns = $this->columnList('clients');
        $select = array_values(array_filter([
            'c.code', 'c.name', 'c.addr1', 'c.addr2', 'c.city', 'c.telephone', 'c.mobile',
            'c.email', 'c.ctype', 'c.grp', 'c.state', 'c.opbalance', 'c.opweight',
            'c.removed', 'c.adate', 'c.smcode', 'c.route', 'c.tin', 'c.idno', 'c.pcardno',
        ], fn ($c) => in_array(substr($c, 2), $columns, true)));

        $query = DB::table('clients as c')->select($select);

        // Depositors are stored as ctype 'C' with grp 'DEP' (see class docblock).
        if ($type === 'D') {
            $query->whereRaw(Legacy::keyMatch('c.ctype'), ['C'])
                ->whereRaw(Legacy::keyMatch('c.grp'), ['DEP']);
        } else {
            $query->whereRaw(Legacy::keyMatch('c.ctype'), [$type]);
            if ($type === 'C' && in_array('grp', $columns, true)) {
                $query->where(function ($q): void {
                    $q->whereNull('c.grp')->orWhereRaw("UPPER(TRIM(COALESCE(c.grp, ''))) <> ?", ['DEP']);
                });
            }
        }

        if (in_array('removed', $columns, true) && !$request->boolean('include_removed')) {
            $query->where(function ($q): void {
                $q->whereNull('c.removed')->orWhere('c.removed', '<>', 1);
            });
        }

        $this->applySearch($query, (string) $request->query('search', ''), array_values(array_filter([
            'c.code', 'c.name', 'c.mobile', 'c.telephone', 'c.city', 'c.email', 'c.idno',
        ], fn ($c) => in_array(substr($c, 2), $columns, true))));

        foreach (['city' => 'c.city', 'group' => 'c.grp', 'state' => 'c.state', 'route' => 'c.route', 'salesman' => 'c.smcode'] as $param => $column) {
            $value = trim((string) $request->query($param, ''));
            if ($value !== '' && in_array(substr($column, 2), $columns, true)) {
                $query->whereRaw(Legacy::keyMatch($column), [Legacy::key($value)]);
            }
        }

        $this->applySort($query, $request, [
            'code' => 'c.code',
            'name' => 'c.name',
            'city' => 'c.city',
            'balance' => 'c.opbalance',
            'added' => 'c.adate',
        ], 'name');

        $page = $this->fetchPage($query, $request);

        return ApiResponse::page(
            $page['rows']->map(fn ($r) => $this->shape($r))->all(),
            $page['total'],
            $page['page'],
            $page['per_page'],
            Legacy::partyTypes()[$type]['plural'] . ' list'
        );
    }

    public function show(Request $request, string $type, string $code): JsonResponse
    {
        $this->assertType($type);

        return $this->legacyJson($request, NativeCustomerController::class, 'get', [], [
            'code' => Legacy::key($code),
            'type' => strtoupper($type),
        ]);
    }

    /** Next auto-generated code for this party type. */
    public function nextCode(Request $request, string $type): JsonResponse
    {
        $type = $this->assertType($type);

        return $this->legacyJson($request, NativeCustomerController::class, 'nextCode', [], ['type' => $type]);
    }

    public function store(Request $request, string $type): JsonResponse
    {
        $type = $this->assertType($type);

        return $this->legacyJson(
            $request,
            NativeCustomerController::class,
            'save',
            array_merge($request->all(), ['type' => $type, 'code' => trim((string) $request->input('code', ''))]),
            [],
            Legacy::partyTypes()[$type]['label'] . ' added successfully'
        );
    }

    public function update(Request $request, string $type, string $code): JsonResponse
    {
        $type = $this->assertType($type);
        $code = Legacy::key($code);

        return $this->legacyJson(
            $request,
            NativeCustomerController::class,
            'save',
            array_merge($request->all(), [
                'type' => $type,
                // `original_code` drives the rename path; a caller that sends a different
                // `code` is asking for a rename, which the legacy method validates.
                'original_code' => $code,
                'code' => Legacy::key($request->input('code', $code)),
            ]),
            [],
            Legacy::partyTypes()[$type]['label'] . ' updated successfully'
        );
    }

    public function destroy(Request $request, string $type, string $code): JsonResponse
    {
        $type = $this->assertType($type);

        return $this->legacyJson(
            $request,
            NativeCustomerController::class,
            'delete',
            ['code' => Legacy::key($code), 'type' => $type],
            [],
            Legacy::partyTypes()[$type]['label'] . ' deleted successfully'
        );
    }

    /** Duplicate-phone check — the legacy form runs this before saving. */
    public function checkPhone(Request $request, string $type): JsonResponse
    {
        $this->assertType($type);

        return $this->legacyJson($request, NativeCustomerController::class, 'checkPhone', [], $request->query());
    }

    /** Duplicate ID-number check. */
    public function checkIdNo(Request $request, string $type): JsonResponse
    {
        $this->assertType($type);

        return $this->legacyJson($request, NativeCustomerController::class, 'checkIdNo', [], $request->query());
    }

    /**
     * Autocomplete for transaction screens. Capped and index-friendly: a prefix match is
     * tried first and only falls back to a contains match when nothing is found (§97).
     */
    public function search(Request $request, string $type): JsonResponse
    {
        $type = $this->assertType($type);
        $term = trim((string) $request->query('q', ''));
        $limit = max(1, min(50, (int) $request->query('limit', 20)));

        if (!$this->hasTable('clients') || $term === '') {
            return ApiResponse::ok([]);
        }

        $base = fn () => DB::table('clients')
            ->selectRaw("TRIM(code) as code, TRIM(COALESCE(name,'')) as name, TRIM(COALESCE(mobile,'')) as mobile, "
                . "TRIM(COALESCE(city,'')) as city, COALESCE(opbalance,0) as opening_balance")
            ->whereRaw(Legacy::keyMatch('ctype'), [$type === 'D' ? 'C' : $type])
            ->when($type === 'D', fn ($q) => $q->whereRaw(Legacy::keyMatch('grp'), ['DEP']))
            ->when(
                in_array('removed', $this->columnList('clients'), true),
                fn ($q) => $q->where(fn ($w) => $w->whereNull('removed')->orWhere('removed', '<>', 1))
            );

        $escaped = str_replace(['%', '_'], ['\%', '\_'], $term);

        $rows = $base()
            ->where(function ($q) use ($escaped): void {
                $q->whereRaw("TRIM(code) LIKE ?", [$escaped . '%'])
                    ->orWhereRaw("TRIM(COALESCE(name,'')) LIKE ?", [$escaped . '%'])
                    ->orWhereRaw("TRIM(COALESCE(mobile,'')) LIKE ?", [$escaped . '%']);
            })
            ->orderBy('name')
            ->limit($limit)
            ->get();

        if ($rows->isEmpty()) {
            $rows = $base()
                ->where(function ($q) use ($escaped): void {
                    $q->whereRaw("TRIM(COALESCE(name,'')) LIKE ?", ['%' . $escaped . '%'])
                        ->orWhereRaw("TRIM(COALESCE(mobile,'')) LIKE ?", ['%' . $escaped . '%']);
                })
                ->orderBy('name')
                ->limit($limit)
                ->get();
        }

        return ApiResponse::ok($rows->all());
    }

    /* ── helpers ────────────────────────────────────────────────────────── */

    private function assertType(string $type): string
    {
        $type = strtoupper(trim($type));

        if (!array_key_exists($type, Legacy::partyTypes())) {
            throw ValidationException::withMessages([
                'type' => ['Unknown party type "' . $type . '". Expected one of: ' . implode(', ', array_keys(Legacy::partyTypes())) . '.'],
            ]);
        }

        return $type;
    }

    private function shape(object $r): array
    {
        $g = fn (string $k, mixed $d = null) => property_exists($r, $k) ? $r->{$k} : $d;

        return [
            'code' => trim((string) $g('code', '')),
            'name' => trim((string) $g('name', '')),
            'address' => trim(implode(', ', array_filter([
                trim((string) $g('addr1', '')),
                trim((string) $g('addr2', '')),
            ]))),
            'city' => trim((string) $g('city', '')),
            'telephone' => trim((string) $g('telephone', '')),
            'mobile' => trim((string) $g('mobile', '')),
            'email' => trim((string) $g('email', '')),
            'ctype' => trim((string) $g('ctype', '')),
            'group' => trim((string) $g('grp', '')),
            'state' => trim((string) $g('state', '')),
            'salesman' => trim((string) $g('smcode', '')),
            'route' => trim((string) $g('route', '')),
            'gstin' => trim((string) $g('tin', '')),
            'id_no' => trim((string) $g('idno', '')),
            'point_card_no' => trim((string) $g('pcardno', '')),
            'opening_balance' => (float) $g('opbalance', 0),
            'opening_weight' => (float) $g('opweight', 0),
            'added_on' => $g('adate'),
            'removed' => (int) $g('removed', 0) === 1,
        ];
    }
}
