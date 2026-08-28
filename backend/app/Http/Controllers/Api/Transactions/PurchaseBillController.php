<?php

namespace App\Http\Controllers\Api\Transactions;

use App\Http\Controllers\Api\Concerns\CallsLegacyController;
use App\Http\Controllers\Api\Concerns\ListsLegacyRecords;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PurchaseBillController as LegacyPurchaseBill;
use App\Support\ApiResponse;
use App\Support\Idempotency;
use App\Support\Legacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Purchase invoice — `purchasem` / `purchased` (+ `purchased_dmddet`).
 *
 * Posting heads used by the legacy save, in order (docs/accounting-posting-logic.md):
 * `CASH`, the selected bank or `CNP` (cheque not presented), the supplier account, `EP`
 * (purchase), `ADD` (other charges), `HMC` (making charge), `TCSAC`, `DISC`, the tax
 * heads `SGST`/`CGST`/`IGST` or `PTAXEXP`, and finally a `ROUND` leg for whatever the
 * `slno` group does not already sum to zero.
 *
 * Writes delegate for the same reason as sales (§58, §108).
 * Permission: MDI_PURCHASE_BILL.
 */
class PurchaseBillController extends Controller
{
    use CallsLegacyController;
    use ListsLegacyRecords;

    public function index(Request $request): JsonResponse
    {
        if (!$this->hasTable('purchasem')) {
            return ApiResponse::error('Table `purchasem` does not exist in this company database.', 503);
        }

        $columns = $this->columnList('purchasem');
        $select = ['p.slno'];
        foreach (['docno', 'billno', 'tdate', 'suppcode', 'netamt', 'billamt', 'taxamt',
                  'discount', 'roundoff', 'cash', 'bank', 'credit', 'cancelled'] as $c) {
            if (in_array($c, $columns, true)) {
                $select[] = 'p.' . $c;
            }
        }

        $query = DB::table('purchasem as p')
            ->select($select)
            ->selectRaw("TRIM(COALESCE(c.name, '')) as supplier_name")
            ->leftJoin('clients as c', DB::raw('UPPER(TRIM(c.code))'), '=', DB::raw('UPPER(TRIM(p.suppcode))'));

        if (in_array('cancelled', $columns, true) && !$request->boolean('include_cancelled')) {
            $query->where(function ($q): void {
                $q->whereNull('p.cancelled')->orWhereRaw("UPPER(TRIM(COALESCE(p.cancelled, ''))) <> ?", ['Y']);
            });
        }

        $from = Legacy::date($request->query('from'));
        $to = Legacy::date($request->query('to'));
        if ($from !== null) {
            $query->whereDate('p.tdate', '>=', $from);
        }
        if ($to !== null) {
            $query->whereDate('p.tdate', '<=', $to);
        }

        $supplier = trim((string) $request->query('supplier', ''));
        if ($supplier !== '') {
            $query->whereRaw(Legacy::keyMatch('p.suppcode'), [Legacy::key($supplier)]);
        }

        $this->applySearch($query, (string) $request->query('search', ''), array_values(array_filter([
            in_array('docno', $columns, true) ? 'p.docno' : null,
            in_array('billno', $columns, true) ? 'p.billno' : null,
            'c.name',
        ])));

        $this->applySort($query, $request, array_filter([
            'date' => 'p.tdate',
            'doc_no' => in_array('docno', $columns, true) ? 'p.docno' : null,
            'amount' => in_array('netamt', $columns, true) ? 'p.netamt' : null,
            'supplier' => 'c.name',
            'slno' => 'p.slno',
        ]), 'date');

        $page = $this->fetchPage($query, $request);

        // `select()` replaces the column list; `selectRaw()` would append aggregates to
        // the plain columns and MySQL rejects that without a GROUP BY.
        $totals = (clone $query)->reorder()->select(DB::raw(
            'COUNT(*) as bills, '
            . (in_array('netamt', $columns, true) ? 'COALESCE(SUM(p.netamt),0)' : '0') . ' as net_amount, '
            . (in_array('taxamt', $columns, true) ? 'COALESCE(SUM(p.taxamt),0)' : '0') . ' as tax_amount'
        ))->first();

        return ApiResponse::page(
            $page['rows']->map(fn ($r) => $this->shape($r))->all(),
            $page['total'],
            $page['page'],
            $page['per_page'],
            'Purchase bill list',
            ['totals' => [
                'bills' => (int) ($totals->bills ?? 0),
                'net_amount' => (float) ($totals->net_amount ?? 0),
                'tax_amount' => (float) ($totals->tax_amount ?? 0),
            ]]
        );
    }

    public function show(Request $request, string $docNo): JsonResponse
    {
        return $this->legacyJson($request, LegacyPurchaseBill::class, 'get', [], array_merge($request->query(), [
            'docno' => $docNo,
            'billno' => $docNo,
        ]), 'Purchase bill');
    }

    public function recalculate(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacyPurchaseBill::class, 'recalc', $request->all(), [], 'Recalculated');
    }

    public function store(Request $request): JsonResponse
    {
        return Idempotency::run(
            (string) $request->header('X-Idempotency-Key', ''),
            $request->user()?->code,
            fn () => $this->legacyJson($request, LegacyPurchaseBill::class, 'save', $request->all(), [], 'Purchase bill saved')
        );
    }

    public function update(Request $request, string $docNo): JsonResponse
    {
        return Idempotency::run(
            (string) $request->header('X-Idempotency-Key', ''),
            $request->user()?->code,
            fn () => $this->legacyJson(
                $request,
                LegacyPurchaseBill::class,
                'save',
                array_merge($request->all(), ['docno' => $docNo, 'mode' => 'edit']),
                [],
                'Purchase bill updated'
            )
        );
    }

    public function cancel(Request $request, string $docNo): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacyPurchaseBill::class,
            'cancelBill',
            array_merge($request->all(), ['docno' => $docNo]),
            [],
            'Purchase bill cancelled'
        );
    }

    public function supplierSearch(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacyPurchaseBill::class, 'supplierSearch', [], $request->query(), 'Suppliers');
    }

    public function supplierDetails(Request $request, string $code): JsonResponse
    {
        return $this->legacyJson($request, LegacyPurchaseBill::class, 'supplierDetails', [], ['code' => $code], 'Supplier');
    }

    public function itemLookup(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacyPurchaseBill::class, 'itemLookup', [], $request->query(), 'Item');
    }

    public function nextNumber(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacyPurchaseBill::class, 'nextBillNo', [], $request->query(), 'Next document number');
    }

    private function shape(object $r): array
    {
        $g = fn (string $k, mixed $d = null) => property_exists($r, $k) ? $r->{$k} : $d;

        return [
            'slno' => (int) $g('slno', 0),
            'doc_no' => trim((string) $g('docno', '')),
            'supplier_bill_no' => trim((string) $g('billno', '')),
            'date' => $g('tdate'),
            'supplier_code' => trim((string) $g('suppcode', '')),
            'supplier_name' => trim((string) $g('supplier_name', '')),
            'net_amount' => (float) $g('netamt', 0),
            'bill_amount' => (float) $g('billamt', 0),
            'tax_amount' => (float) $g('taxamt', 0),
            'discount' => (float) $g('discount', 0),
            'round_off' => (float) $g('roundoff', 0),
            'cash' => (float) $g('cash', 0),
            'bank' => (float) $g('bank', 0),
            'credit' => (float) $g('credit', 0),
            'is_cancelled' => strtoupper(trim((string) $g('cancelled', ''))) === 'Y',
        ];
    }
}
