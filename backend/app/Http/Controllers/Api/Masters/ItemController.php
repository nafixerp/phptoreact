<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\Api\Concerns\CallsLegacyController;
use App\Http\Controllers\Api\Concerns\ListsLegacyRecords;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ItemMasterController as LegacyItemMaster;
use App\Support\ApiResponse;
use App\Support\Legacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Item master — `items`. Permission: MDI_ITEM_MASTER.
 *
 * `items` has **73 columns** and its save routine maps 50+ request fields, clamps enums,
 * zeroes opening/closing stock columns on insert, and cascades a code rename across nine
 * tables. Deleting is refused for a reserved item and for any item with movement in
 * `salesd`, `salesrd`, `purchased`, `purchaserd`, `orderd`, `repaird`, `smithd`,
 * `refineryd` or `itemadj`.
 *
 * Writes therefore delegate to {@see LegacyItemMaster}, which is the production
 * implementation of all of that. Reads are served directly so the list endpoint can
 * paginate and sort in SQL, which the legacy screen does not do (it fetches up to 500
 * rows and filters in the browser).
 */
class ItemController extends Controller
{
    use CallsLegacyController;
    use ListsLegacyRecords;

    public function index(Request $request): JsonResponse
    {
        if (!$this->hasTable('items')) {
            return ApiResponse::error('Table `items` does not exist in this company database.', 503);
        }

        $columns = $this->columnList('items');
        $select = [];
        foreach ([
            'code', 'name', 'regionalname', 'itype', 'grpcode', 'subgrpcode', 'qtype',
            'touch', 'wastage', 'mcharge', 'vaperc', 'rate', 'qty', 'weight', 'stonewgt',
            'disabled', 'reserve', 'ornament', 'taxable', 'bccompulsory', 'defstktype', 'saccode',
        ] as $c) {
            if (in_array($c, $columns, true)) {
                $select[] = 'i.' . $c;
            }
        }

        $query = DB::table('items as i')
            ->select($select)
            ->selectRaw("TRIM(COALESCE(g.name, '')) as group_name")
            ->leftJoin('itemgrp as g', DB::raw('UPPER(TRIM(g.code))'), '=', DB::raw('UPPER(TRIM(i.grpcode))'));

        $this->applySearch($query, (string) $request->query('search', ''), ['i.code', 'i.name', 'i.regionalname']);

        foreach ([
            'group' => 'i.grpcode',
            'subgroup' => 'i.subgrpcode',
            'purity' => 'i.qtype',
            'type' => 'i.itype',
        ] as $param => $column) {
            $value = trim((string) $request->query($param, ''));
            if ($value !== '') {
                $query->whereRaw(Legacy::keyMatch($column), [Legacy::key($value)]);
            }
        }

        // The legacy list hides disabled items unless the screen asks for them.
        if (in_array('disabled', $columns, true) && !$request->boolean('include_disabled')) {
            $query->where(function ($q): void {
                $q->whereNull('i.disabled')->orWhere('i.disabled', '=', 0);
            });
        }

        $this->applySort($query, $request, [
            'code' => 'i.code',
            'name' => 'i.name',
            'group' => 'i.grpcode',
            'weight' => 'i.weight',
            'qty' => 'i.qty',
            'rate' => 'i.rate',
        ], 'name');

        $page = $this->fetchPage($query, $request);

        return ApiResponse::page(
            $page['rows']->map(fn ($r) => $this->shape($r))->all(),
            $page['total'],
            $page['page'],
            $page['per_page'],
            'Item list'
        );
    }

    /** Full record, every column, for the edit form. */
    public function show(Request $request, string $code): JsonResponse
    {
        if (!$this->hasTable('items')) {
            return ApiResponse::error('Table `items` does not exist in this company database.', 503);
        }

        $row = DB::table('items')
            ->whereRaw(Legacy::keyMatch('code'), [Legacy::key($code)])
            ->first();

        if ($row === null) {
            return ApiResponse::notFound('Item "' . $code . '" not found.');
        }

        $out = [];
        foreach ((array) $row as $k => $v) {
            $out[$k] = is_string($v) ? trim($v) : $v;
        }

        return ApiResponse::ok($out);
    }

    /** Autocomplete for transaction screens — always capped (§97). */
    public function search(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacyItemMaster::class, 'search', [], [
            'search' => (string) $request->query('q', $request->query('search', '')),
        ], 'Item search');
    }

    /** Dropdown data (groups, sub-groups, purities, stock types, smiths, bill types). */
    public function options(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacyItemMaster::class, 'options', [], [], 'Item options');
    }

    public function store(Request $request): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacyItemMaster::class,
            'save',
            $this->toLegacyInputs($request, 'add'),
            [],
            'Item added successfully'
        );
    }

    public function update(Request $request, string $code): JsonResponse
    {
        $inputs = $this->toLegacyInputs($request, 'edit');
        $inputs['code'] = Legacy::key($code);

        return $this->legacyJson($request, LegacyItemMaster::class, 'save', $inputs, [], 'Item updated successfully');
    }

    public function destroy(Request $request, string $code): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacyItemMaster::class,
            'delete',
            ['code' => Legacy::key($code)],
            [],
            'Item deleted successfully'
        );
    }

    public function exists(Request $request, string $code): JsonResponse
    {
        return $this->legacyJson($request, LegacyItemMaster::class, 'codeExists', ['code' => Legacy::key($code)]);
    }

    /** Rename an item code, cascading into the tables that reference it. */
    public function rename(Request $request, string $code): JsonResponse
    {
        $data = $request->validate(['new_code' => ['required', 'string', 'max:10']]);

        return $this->legacyJson($request, LegacyItemMaster::class, 'renameCode', [
            'code' => Legacy::key($code),
            'old_code' => Legacy::key($code),
            'new_code' => Legacy::key($data['new_code']),
        ], [], 'Item code renamed');
    }

    /**
     * REST field names → the input names {@see LegacyItemMaster::payloadFromRequest()}
     * reads. Only keys the caller actually sent are forwarded, so a partial update does
     * not silently blank the other 60 columns.
     */
    private function toLegacyInputs(Request $request, string $mode): array
    {
        $map = [
            'code' => 'code',
            'name' => 'desc',                 // legacy input is `desc`; column is `name`
            'regional_name' => 'regional',
            'group_code' => 'grpcode',
            'sub_group_code' => 'subgrpcode',
            'item_type' => 'itype',
            'wastage' => 'wastage',
            'making_charge' => 'mcrate',
            'opening_cost' => 'opcost',
            'cost' => 'cost',
            'va_percent' => 'vaperc',
            'va_per_qty' => 'vaperqty',
            'ornament' => 'ornament',
            'touch' => 'touch',
            'reorder_lower' => 'rollower',
            'reorder_upper' => 'rolupper',
            'reorder_lower_qty' => 'rollowerqty',
            'reorder_upper_qty' => 'rolupperqty',
            'default_qty' => 'defqty',
            'foreign_code' => 'frcode',
            'stock_type' => 'stktype',
            'purity_type' => 'qtype',
            'default_smith' => 'smith',
            'footer_english' => 'footer_e',
            'footer_regional' => 'footer_m',
            'stone_margin' => 'stonemarg',
            'rate' => 'rate',
            'wholesale_rate' => 'wsrate',
            'smith_mc' => 'smithmc',
            'jewellery_mc' => 'jewlmc',
            'schedule' => 'shedule',
            'vat_code' => 'vatcode',
            'stock_touch' => 'stktouch',
            'diamond_platinum' => 'dmdplt',
            'jewellery_touch' => 'jewltouch',
            'purchase_rate' => 'prate',
            'sac_code' => 'saccode',
            'bill_type' => 'billtype',
            'sticker_weight' => 'stickerwgt',
            'min_va_percent' => 'minvap',
            'stock_in_numbers' => 'stkinnos',
            'reserved' => 'reserve',
            'disabled' => 'disable',
            'hide_in_stock_report' => 'dontshowinstkrep',
            'taxable' => 'taxable',
            'tax_internal' => 'taxinternal',
            'cess_internal' => 'cessinternal',
            'print_va_amount' => 'printvaamt',
            'barcode_compulsory' => 'bccompulsory',
            'no_discount' => 'nodisc',
            'stone_mandatory' => 'stonemust',
            'va_offer' => 'vaoffer',
        ];

        $inputs = ['mode' => $mode];
        foreach ($map as $rest => $legacy) {
            if ($request->has($rest)) {
                $inputs[$legacy] = $request->input($rest);
            } elseif ($request->has($legacy)) {
                // Accept the legacy name too, so existing callers keep working.
                $inputs[$legacy] = $request->input($legacy);
            }
        }

        return $inputs;
    }

    private function shape(object $r): array
    {
        $g = fn (string $k, mixed $d = null) => property_exists($r, $k) ? $r->{$k} : $d;

        return [
            'code' => trim((string) $g('code', '')),
            'name' => trim((string) $g('name', '')),
            'regional_name' => trim((string) $g('regionalname', '')),
            'item_type' => trim((string) $g('itype', '')),
            'group_code' => trim((string) $g('grpcode', '')),
            'group_name' => trim((string) $g('group_name', '')),
            'sub_group_code' => trim((string) $g('subgrpcode', '')),
            'purity_type' => trim((string) $g('qtype', '')),
            'touch' => (float) $g('touch', 0),
            'wastage' => (float) $g('wastage', 0),
            'making_charge' => (float) $g('mcharge', 0),
            'va_percent' => (float) $g('vaperc', 0),
            'rate' => (float) $g('rate', 0),
            'qty' => (float) $g('qty', 0),
            'weight' => (float) $g('weight', 0),
            'stone_weight' => (float) $g('stonewgt', 0),
            'stock_type' => trim((string) $g('defstktype', '')),
            'sac_code' => trim((string) $g('saccode', '')),
            'ornament' => strtoupper(trim((string) $g('ornament', ''))) === 'Y',
            'taxable' => strtoupper(trim((string) $g('taxable', ''))) === 'Y',
            'barcode_compulsory' => strtoupper(trim((string) $g('bccompulsory', ''))) === 'Y',
            'reserved' => strtoupper(trim((string) $g('reserve', ''))) === 'Y',
            'disabled' => (int) $g('disabled', 0) === 1,
        ];
    }
}
