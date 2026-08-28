<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\AccountMasterController as LegacyAccountMaster;
use App\Http\Controllers\Api\Concerns\CallsLegacyController;
use App\Http\Controllers\Api\Concerns\ListsLegacyRecords;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use App\Support\Legacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Chart of accounts — `accountm`, `accountg`, `accountgbs`. Permission: MDI_ACCOUNTS_MASTER.
 *
 * The rules that must not be re-derived (`docs/accounting-posting-logic.md`, §5 of the audit):
 *   • **opening balance sign**: a debit opening is stored **negative**, a credit **positive**;
 *   • the active opening column is `opbal` at control level 1 and `opbalb` otherwise;
 *   • `bshead` is mandatory for asset and liability accounts;
 *   • `accode` becomes immutable once the account has `daybook` rows;
 *   • reserved and party-linked accounts cannot be deleted here;
 *   • an account with postings cannot be deleted at all.
 *
 * Writes therefore delegate to {@see LegacyAccountMaster}, which implements all of it.
 * The list endpoint is served here so it can paginate in SQL — `accountm` holds 11,086
 * rows in the supplied dump, and the legacy list caps at 500 without paging.
 */
class AccountController extends Controller
{
    use CallsLegacyController;
    use ListsLegacyRecords;

    public function index(Request $request): JsonResponse
    {
        if (!$this->hasTable('accountm')) {
            return ApiResponse::error('Table `accountm` does not exist in this company database.', 503);
        }

        $columns = $this->columnList('accountm');
        $level = (int) $request->session()->get('gilevel', 1);
        $openingColumn = ($level === 1 || !in_array('opbalb', $columns, true)) ? 'opbal' : 'opbalb';
        $weightColumn = ($level === 1 || !in_array('opwgtb', $columns, true)) ? 'opwgt' : 'opwgtb';

        $select = ['a.accode', 'a.name'];
        foreach (['actype1', 'actype2', 'grcode', 'bshead', 'reserve', 'blocked', 'removed', 'control', 'note'] as $c) {
            if (in_array($c, $columns, true)) {
                $select[] = 'a.' . $c;
            }
        }

        $query = DB::table('accountm as a')
            ->select($select)
            ->selectRaw('COALESCE(a.' . $openingColumn . ', 0) as opening_balance')
            ->selectRaw(in_array($weightColumn, $columns, true) ? 'COALESCE(a.' . $weightColumn . ', 0) as opening_weight' : '0 as opening_weight')
            ->selectRaw("TRIM(COALESCE(g.name, '')) as group_name")
            ->leftJoin('accountg as g', DB::raw('UPPER(TRIM(g.grcode))'), '=', DB::raw('UPPER(TRIM(a.grcode))'));

        if (in_array('removed', $columns, true) && !$request->boolean('include_removed')) {
            $query->whereRaw('(a.removed <> 1 OR a.removed IS NULL)');
        }

        // Party accounts (customers, suppliers, goldsmiths, refiners, jewellery) are
        // maintained on the party screens, so the account list hides them by default —
        // matching the legacy `list_all` action.
        if (in_array('actype2', $columns, true) && !$request->boolean('include_party_accounts')) {
            $query->whereNotIn(DB::raw('UPPER(TRIM(COALESCE(a.actype2, \'\')))'), ['C', 'S', 'G', 'R', 'J']);
        }

        foreach (['class' => 'a.actype1', 'group' => 'a.grcode', 'bs_head' => 'a.bshead'] as $param => $column) {
            $value = trim((string) $request->query($param, ''));
            if ($value !== '') {
                $query->whereRaw(Legacy::keyMatch($column), [Legacy::key($value)]);
            }
        }

        $this->applySearch($query, (string) $request->query('search', ''), ['a.accode', 'a.name']);
        $this->applySort($query, $request, [
            'code' => 'a.accode',
            'name' => 'a.name',
            'group' => 'a.grcode',
            'balance' => 'a.' . $openingColumn,
        ], 'name');

        $page = $this->fetchPage($query, $request);

        return ApiResponse::page(
            $page['rows']->map(fn ($r) => $this->shape($r))->all(),
            $page['total'],
            $page['page'],
            $page['per_page'],
            'Account list',
            ['context' => ['control_level' => $level, 'opening_column' => $openingColumn]]
        );
    }

    public function show(Request $request, string $code): JsonResponse
    {
        return $this->legacyJson($request, LegacyAccountMaster::class, 'apiAccount', [
            'action' => 'load',
            'accode' => Legacy::key($code),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacyAccountMaster::class,
            'apiAccount',
            array_merge($request->all(), ['action' => 'save', 'mode' => 'A']),
            [],
            'Account added successfully'
        );
    }

    public function update(Request $request, string $code): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacyAccountMaster::class,
            'apiAccount',
            array_merge($request->all(), ['action' => 'save', 'mode' => 'E', 'accode' => Legacy::key($code)]),
            [],
            'Account updated successfully'
        );
    }

    public function destroy(Request $request, string $code): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacyAccountMaster::class,
            'apiAccount',
            ['action' => 'delete', 'accode' => Legacy::key($code)],
            [],
            'Account deleted successfully'
        );
    }

    /** Pre-save validation the legacy form runs on blur (duplicate code, immutability). */
    public function validateCode(Request $request, string $code): JsonResponse
    {
        return $this->legacyJson($request, LegacyAccountMaster::class, 'apiAccount', [
            'action' => 'validate',
            'accode' => Legacy::key($code),
            'mode' => strtoupper((string) $request->query('mode', 'A')),
        ]);
    }

    /** Capped autocomplete over non-party accounts. */
    public function search(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacyAccountMaster::class, 'apiAccount', [
            'action' => 'list_all',
            'search' => (string) $request->query('q', $request->query('search', '')),
            'limit' => (int) $request->query('limit', 50),
        ], [], 'Account search');
    }

    /* ── account groups (`accountg`) ─────────────────────────────────────── */

    public function groups(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacyAccountMaster::class, 'apiAccount', [
            'action' => 'list',
            'type' => 'groups',
            'search' => (string) $request->query('q', ''),
        ], [], 'Account groups');
    }

    public function saveGroup(Request $request): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacyAccountMaster::class,
            'apiGroups',
            array_merge($request->all(), ['action' => $request->input('action', 'save')]),
            [],
            'Account group saved'
        );
    }

    /* ── balance-sheet heads (`accountgbs`) ──────────────────────────────── */

    public function bsHeads(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacyAccountMaster::class, 'apiAccount', [
            'action' => 'list',
            'type' => 'bs_heads',
        ], [], 'Balance sheet heads');
    }

    public function saveBsHead(Request $request): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacyAccountMaster::class,
            'apiBSHeads',
            array_merge($request->all(), ['action' => $request->input('action', 'save')]),
            [],
            'Balance sheet head saved'
        );
    }

    private function shape(object $r): array
    {
        $g = fn (string $k, mixed $d = null) => property_exists($r, $k) ? $r->{$k} : $d;
        $opening = (float) $g('opening_balance', 0);
        $classes = Legacy::accountClasses();
        $class = strtoupper(trim((string) $g('actype1', '')));

        return [
            'accode' => trim((string) $g('accode', '')),
            'name' => trim((string) $g('name', '')),
            'class' => $class,
            'class_label' => $classes[$class] ?? '',
            'special_type' => strtoupper(trim((string) $g('actype2', ''))),
            'group_code' => trim((string) $g('grcode', '')),
            'group_name' => trim((string) $g('group_name', '')),
            'bs_head' => trim((string) $g('bshead', '')),
            // Sign convention: stored negative = debit, positive = credit
            // (docs/accounting-posting-logic.md).
            'opening_balance' => abs($opening),
            'opening_side' => $opening <= 0 ? 'Dr' : 'Cr',
            'opening_signed' => $opening,
            'opening_weight' => (float) $g('opening_weight', 0),
            'reserved' => strtoupper(trim((string) $g('reserve', ''))) === 'Y',
            'blocked' => strtoupper(trim((string) $g('blocked', ''))) === 'Y',
            'removed' => (int) $g('removed', 0) === 1,
            'note' => trim((string) $g('note', '')),
        ];
    }
}
