<?php

namespace App\Http\Controllers\Api\Transactions;

use App\Http\Controllers\Api\Concerns\CallsLegacyController;
use App\Http\Controllers\Api\Concerns\ListsLegacyRecords;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SalesBillController as LegacySalesBill;
use App\Support\ApiResponse;
use App\Support\Idempotency;
use App\Support\Legacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Sales invoice and quotation — `salesm` / `salesd` (+ `spdmddet` for stone lines).
 *
 * {@see LegacySalesBill} is 5,891 lines and the single most consequential file in the
 * application. One save touches:
 *
 *   • `salesm` + `salesd` (+ `spdmddet`)                     the document
 *   • `daybook` + `daybookpart` (+ `daybookratewgt`)         the ledger
 *   • `itemsstk` and `barcode`                               stock: aggregate and per-piece
 *   • `pdclist`                                              post-dated cheques
 *   • `cpoints` / `pcard`                                    loyalty points
 *
 * …and applies old-gold exchange (posted to the `EP` purchase head), wastage and
 * making-charge slabs (`mctable`, party-override `pmctable`, `wastagetable`),
 * intra/inter-state GST selection from `clients.state`, discount, cess, and a final
 * `ROUND` leg computed as the negation of `SUM(daybook.amount)` for the `slno` so the
 * voucher balances to zero.
 *
 * Every one of those is a place a re-implementation could silently disagree with the
 * running system, so writes delegate. This controller supplies the REST shape, SQL-side
 * paging for the list, and idempotency on save.
 *
 * Permissions: MDI_SALES_BILL_NEW / MDI_SALES_QUOTATION (and the EDIT / CANCEL / PRINT
 * variants), resolved per action.
 */
class SalesBillController extends Controller
{
    use CallsLegacyController;
    use ListsLegacyRecords;

    /** Screen bootstrap: rates, counters, salesmen, bill types, tax setup, next number. */
    public function init(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacySalesBill::class, 'nextBillNo', [], $request->query(), 'Sales bill defaults');
    }

    /**
     * Register-style list, paginated in SQL.
     *
     * The legacy `search` endpoint caps its result set and filters in the browser;
     * `salesm` holds 2,059 rows in the supplied dump and grows with every sale, so the
     * list is served here instead (§26).
     */
    public function index(Request $request): JsonResponse
    {
        if (!$this->hasTable('salesm')) {
            return ApiResponse::error('Table `salesm` does not exist in this company database.', 503);
        }

        $columns = $this->columnList('salesm');
        $select = ['s.slno', 's.billno', 's.tdate'];
        foreach (['custcode', 'smcode', 'counter', 'netamt', 'billamt', 'taxamt', 'discount',
                  'roundoff', 'cash', 'bank', 'credit', 'billtype', 'cancelled', 'qtn'] as $c) {
            if (in_array($c, $columns, true)) {
                $select[] = 's.' . $c;
            }
        }

        $query = DB::table('salesm as s')
            ->select($select)
            ->selectRaw("TRIM(COALESCE(c.name, '')) as customer_name")
            ->leftJoin('clients as c', DB::raw('UPPER(TRIM(c.code))'), '=', DB::raw('UPPER(TRIM(s.custcode))'));

        // Quotations and invoices live in the same table, separated by `qtn`.
        if (in_array('qtn', $columns, true)) {
            $wantQuotation = $request->boolean('quotation');
            $query->where(function ($q) use ($wantQuotation): void {
                $wantQuotation
                    ? $q->whereRaw("UPPER(TRIM(COALESCE(qtn, ''))) = ?", ['Y'])
                    : $q->where(fn ($w) => $w->whereNull('qtn')->orWhereRaw("UPPER(TRIM(COALESCE(qtn, ''))) <> ?", ['Y']));
            });
        }

        if (in_array('cancelled', $columns, true) && !$request->boolean('include_cancelled')) {
            $query->where(function ($q): void {
                $q->whereNull('s.cancelled')->orWhereRaw("UPPER(TRIM(COALESCE(s.cancelled, ''))) <> ?", ['Y']);
            });
        }

        $from = Legacy::date($request->query('from'));
        $to = Legacy::date($request->query('to'));
        if ($from !== null) {
            $query->whereDate('s.tdate', '>=', $from);
        }
        if ($to !== null) {
            $query->whereDate('s.tdate', '<=', $to);
        }

        foreach (['customer' => 's.custcode', 'salesman' => 's.smcode', 'counter' => 's.counter', 'bill_type' => 's.billtype'] as $param => $column) {
            $value = trim((string) $request->query($param, ''));
            if ($value !== '' && in_array(substr($column, 2), $columns, true)) {
                $query->whereRaw(Legacy::keyMatch($column), [Legacy::key($value)]);
            }
        }

        $this->applySearch($query, (string) $request->query('search', ''), ['s.billno', 'c.name', 'c.mobile']);
        $this->applySort($query, $request, [
            'date' => 's.tdate',
            'bill_no' => 's.billno',
            'amount' => 's.netamt',
            'customer' => 'c.name',
            'slno' => 's.slno',
        ], 'date');

        $page = $this->fetchPage($query, $request);

        // Totals for the whole filtered set, not just this page — the legacy register
        // footer shows period totals. `select()` replaces the column list rather than
        // appending, which would mix aggregates with plain columns and no GROUP BY.
        $totals = (clone $query)->reorder()->select(DB::raw(
            'COUNT(*) as bills, '
            . (in_array('netamt', $columns, true) ? 'COALESCE(SUM(s.netamt),0)' : '0') . ' as net_amount, '
            . (in_array('taxamt', $columns, true) ? 'COALESCE(SUM(s.taxamt),0)' : '0') . ' as tax_amount, '
            . (in_array('discount', $columns, true) ? 'COALESCE(SUM(s.discount),0)' : '0') . ' as discount'
        ))->first();

        return ApiResponse::page(
            $page['rows']->map(fn ($r) => $this->shape($r))->all(),
            $page['total'],
            $page['page'],
            $page['per_page'],
            'Sales bill list',
            ['totals' => [
                'bills' => (int) ($totals->bills ?? 0),
                'net_amount' => (float) ($totals->net_amount ?? 0),
                'tax_amount' => (float) ($totals->tax_amount ?? 0),
                'discount' => (float) ($totals->discount ?? 0),
            ]]
        );
    }

    /** Full document — header, detail lines, stone lines, payment split. */
    public function show(Request $request, string $billNo): JsonResponse
    {
        return $this->legacyJson($request, LegacySalesBill::class, 'get', [], array_merge($request->query(), [
            'billno' => $billNo,
            'bill_no' => $billNo,
        ]), 'Sales bill');
    }

    /**
     * Recalculate totals for the current line set without saving.
     *
     * This is what keeps the React form's arithmetic identical to the server's: the grid
     * shows the server's numbers rather than a second implementation of the wastage /
     * making-charge / tax / round-off sequence (§14 — "Maintain the original calculation
     * sequence exactly").
     */
    public function recalculate(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacySalesBill::class, 'recalc', $request->all(), [], 'Recalculated');
    }

    public function store(Request $request): JsonResponse
    {
        return Idempotency::run(
            (string) $request->header('X-Idempotency-Key', ''),
            $request->user()?->code,
            fn () => $this->legacyJson($request, LegacySalesBill::class, 'save', $request->all(), [], 'Sales bill saved')
        );
    }

    public function update(Request $request, string $billNo): JsonResponse
    {
        return Idempotency::run(
            (string) $request->header('X-Idempotency-Key', ''),
            $request->user()?->code,
            fn () => $this->legacyJson(
                $request,
                LegacySalesBill::class,
                'save',
                array_merge($request->all(), ['billno' => $billNo, 'mode' => 'edit']),
                [],
                'Sales bill updated'
            )
        );
    }

    /**
     * Cancel — never a delete.
     *
     * The legacy cancel reverses stock, ledger, tax and loyalty atomically and records
     * the cancellation in `cancelled_bill_audits` and `delpart` (§90). Deleting the row
     * instead would strand the postings.
     */
    public function cancel(Request $request, string $billNo): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacySalesBill::class,
            'cancelBill',
            array_merge($request->all(), ['billno' => $billNo]),
            [],
            'Sales bill cancelled'
        );
    }

    public function confirm(Request $request, string $billNo): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacySalesBill::class,
            'confirmBill',
            array_merge($request->all(), ['billno' => $billNo]),
            [],
            'Sales bill confirmed'
        );
    }

    /** Customer autocomplete scoped to the sales screen (includes balance and dues). */
    public function customerSearch(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacySalesBill::class, 'customerSearch', [], $request->query(), 'Customers');
    }

    public function customerDetails(Request $request, string $code): JsonResponse
    {
        return $this->legacyJson($request, LegacySalesBill::class, 'customerDetails', [], ['code' => $code], 'Customer');
    }

    /** Item / barcode lookup: resolves a scanned barcode or an item code to a bill line. */
    public function itemLookup(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacySalesBill::class, 'itemLookup', [], $request->query(), 'Item');
    }

    public function nextNumber(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacySalesBill::class, 'nextBillNo', [], $request->query(), 'Next bill number');
    }

    public function checkNumber(Request $request): JsonResponse
    {
        return $this->legacyJson($request, LegacySalesBill::class, 'checkBillNo', [], $request->query(), 'Bill number check');
    }

    /** Indian e-invoice (IRP) JSON generation. */
    public function eInvoice(Request $request, string $billNo): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacySalesBill::class,
            'generateEInvoice',
            array_merge($request->all(), ['billno' => $billNo]),
            [],
            'E-invoice generated'
        );
    }

    public function eWayBill(Request $request, string $billNo): JsonResponse
    {
        return $this->legacyJson(
            $request,
            LegacySalesBill::class,
            'generateEWayBill',
            array_merge($request->all(), ['billno' => $billNo]),
            [],
            'E-way bill generated'
        );
    }

    private function shape(object $r): array
    {
        $g = fn (string $k, mixed $d = null) => property_exists($r, $k) ? $r->{$k} : $d;

        return [
            'slno' => (int) $g('slno', 0),
            'bill_no' => trim((string) $g('billno', '')),
            'date' => $g('tdate'),
            'customer_code' => trim((string) $g('custcode', '')),
            'customer_name' => trim((string) $g('customer_name', '')),
            'salesman' => trim((string) $g('smcode', '')),
            'counter' => trim((string) $g('counter', '')),
            'bill_type' => trim((string) $g('billtype', '')),
            'net_amount' => (float) $g('netamt', 0),
            'bill_amount' => (float) $g('billamt', 0),
            'tax_amount' => (float) $g('taxamt', 0),
            'discount' => (float) $g('discount', 0),
            'round_off' => (float) $g('roundoff', 0),
            'cash' => (float) $g('cash', 0),
            'bank' => (float) $g('bank', 0),
            'credit' => (float) $g('credit', 0),
            'is_quotation' => strtoupper(trim((string) $g('qtn', ''))) === 'Y',
            'is_cancelled' => strtoupper(trim((string) $g('cancelled', ''))) === 'Y',
        ];
    }
}
