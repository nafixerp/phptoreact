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
        foreach ([
            'custcode', 'custname', 'mobno', 'smcode', 'counter', 'saletype',
            'billamt', 'netamt', 'staxamt', 'discount', 'discamt', 'round',
            'advance', 'sretamt', 'status', 'control',
        ] as $column) {
            if (in_array($column, $columns, true)) {
                $select[] = 's.' . $column;
            }
        }

        $query = DB::table('salesm as s')
            ->select($select)
            ->selectRaw("TRIM(COALESCE(c.name, '')) as client_name")
            ->leftJoin('clients as c', DB::raw('UPPER(TRIM(c.code))'), '=', DB::raw('UPPER(TRIM(s.custcode))'));

        /*
         * Quotations and invoices share `salesm`. The discriminator is `control`, not a
         * flag column: SalesBillController::quotationList() selects `control = 2`, and
         * invoices are everything else. There is no `qtn` column in this schema.
         */
        if (in_array('control', $columns, true)) {
            $request->boolean('quotation')
                ? $query->where('s.control', 2)
                : $query->where(function ($q): void {
                    $q->whereNull('s.control')->orWhere('s.control', '<>', 2);
                });
        }

        /*
         * Cancellation is `status = 0` (SalesBillController lines 609, 699, 4331), not a
         * `cancelled` column. Cancelled bills are hidden unless asked for, because a
         * register that silently includes them overstates the period.
         */
        if (in_array('status', $columns, true) && !$request->boolean('include_cancelled')) {
            $query->where(function ($q): void {
                $q->whereNull('s.status')->orWhere('s.status', '<>', 0);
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

        foreach (['customer' => 's.custcode', 'salesman' => 's.smcode', 'counter' => 's.counter'] as $param => $column) {
            $value = trim((string) $request->query($param, ''));
            if ($value !== '' && in_array(substr($column, 2), $columns, true)) {
                $query->whereRaw(Legacy::keyMatch($column), [Legacy::key($value)]);
            }
        }

        $this->applySearch($query, (string) $request->query('search', ''), array_values(array_filter([
            's.billno',
            in_array('custname', $columns, true) ? 's.custname' : null,
            in_array('mobno', $columns, true) ? 's.mobno' : null,
            'c.name',
        ])));

        $this->applySort($query, $request, array_filter([
            'date' => 's.tdate',
            'bill_no' => 's.billno',
            'amount' => in_array('netamt', $columns, true) ? 's.netamt' : null,
            'customer' => in_array('custname', $columns, true) ? 's.custname' : 'c.name',
            'slno' => 's.slno',
        ]), 'date');

        $page = $this->fetchPage($query, $request);

        /*
         * Period totals for the whole filtered set, which is what a register footer
         * means — summing the visible page would understate it.
         *
         * `select()` replaces the column list; `selectRaw()` would append aggregates to
         * the plain columns, which MySQL rejects without a GROUP BY.
         */
        $sum = fn (string $column) => in_array($column, $columns, true)
            ? "COALESCE(SUM(s.{$column}), 0)"
            : '0';

        $totals = (clone $query)->reorder()->select(DB::raw(
            'COUNT(*) as bills, '
            . $sum('netamt') . ' as net_amount, '
            . $sum('billamt') . ' as gross_amount, '
            . $sum('staxamt') . ' as tax_amount, '
            . $sum('discount') . ' as discount'
        ))->first();

        return ApiResponse::page(
            $page['rows']->map(fn ($row) => $this->shape($row))->all(),
            $page['total'],
            $page['page'],
            $page['per_page'],
            $request->boolean('quotation') ? 'Quotation list' : 'Sales bill list',
            ['totals' => [
                'bills' => (int) ($totals->bills ?? 0),
                'net_amount' => (float) ($totals->net_amount ?? 0),
                'gross_amount' => (float) ($totals->gross_amount ?? 0),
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

        // `custname` is denormalised onto salesm; `clients.name` is the current master
        // value. The bill's own copy wins, because that is what was printed on it.
        $customer = trim((string) $g('custname', '')) ?: trim((string) $g('client_name', ''));

        return [
            'slno' => (int) $g('slno', 0),
            'bill_no' => trim((string) $g('billno', '')),
            'date' => $g('tdate'),
            'customer_code' => trim((string) $g('custcode', '')),
            'customer_name' => $customer,
            'mobile' => trim((string) $g('mobno', '')),
            'salesman' => trim((string) $g('smcode', '')),
            'counter' => trim((string) $g('counter', '')),
            'sale_type' => trim((string) $g('saletype', '')),
            'gross_amount' => (float) $g('billamt', 0),
            'net_amount' => (float) $g('netamt', 0),
            'tax_amount' => (float) $g('staxamt', 0),
            'discount' => (float) $g('discount', 0),
            'round_off' => (float) $g('round', 0),
            'advance' => (float) $g('advance', 0),
            'return_amount' => (float) $g('sretamt', 0),
            'control' => (int) $g('control', 1),
            // control = 2 marks a quotation; status = 0 marks a cancelled document.
            'is_quotation' => (int) $g('control', 1) === 2,
            'is_cancelled' => $g('status') !== null && (int) $g('status') === 0,
        ];
    }
}
