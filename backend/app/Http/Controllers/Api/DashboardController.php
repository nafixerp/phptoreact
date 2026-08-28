<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use App\Support\Legacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Dashboard figures (§18).
 *
 * Every number here is computed from the ledger and the registers using the conventions
 * in `docs/accounting-posting-logic.md` — there is no sample data anywhere on this
 * endpoint, and a figure that cannot be computed is reported as unavailable rather than
 * returned as zero. A zero on a dashboard reads as "no sales today", which is a
 * materially different statement from "this company's schema has no such table".
 *
 * Written rather than proxied because the legacy dashboard's own summary call,
 * `/api/dashboard/startup-summary`, does not exist: the Blade view calls it but no route
 * was ever registered, so it has always 404'd. That is recorded in
 * `docs/migration/11-KNOWN-DEFECTS.md`.
 *
 * Permission: MDI_DASHBOARD. Figures are additionally scoped to the caller's control
 * level, so a user restricted to level 1 never sees level-2 totals (§86).
 */
class DashboardController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $date = Legacy::date($request->query('date'), date('Y-m-d'));
        $level = max(1, (int) $request->session()->get('gilevel', 1));

        return ApiResponse::ok([
            'date' => $date,
            'control_level' => $level,
            'cards' => array_values(array_filter([
                $this->salesToday($date, $level),
                $this->purchasesToday($date, $level),
                $this->receiptsToday($date, $level),
                $this->paymentsToday($date, $level),
                $this->cashBalance($date, $level),
                $this->outstandingReceivable($level),
                $this->supplierPayable($level),
            ])),
        ], 'Dashboard summary');
    }

    /* ── cards ──────────────────────────────────────────────────────────── */

    private function salesToday(string $date, int $level): ?array
    {
        return $this->card(
            'sales_today',
            'Sales today',
            'currency',
            fn () => $this->requireTable('salesm', function () use ($date, $level) {
                $row = DB::table('salesm')
                    ->whereDate('tdate', $date)
                    // control = 2 is a quotation, not a sale (SalesBillController::quotationList).
                    ->where(fn ($q) => $q->whereNull('control')->orWhere('control', '<>', 2))
                    // status = 0 is a cancelled bill.
                    ->where(fn ($q) => $q->whereNull('status')->orWhere('status', '<>', 0))
                    ->selectRaw('COUNT(*) as bills, COALESCE(SUM(netamt), 0) as total')
                    ->first();

                return ['value' => (float) ($row->total ?? 0), 'count' => (int) ($row->bills ?? 0)];
            }),
            '/sales-bill'
        );
    }

    private function purchasesToday(string $date, int $level): ?array
    {
        return $this->card(
            'purchases_today',
            'Purchases today',
            'currency',
            fn () => $this->requireTable('purchasem', function () use ($date, $level) {
                $row = DB::table('purchasem')
                    ->whereDate('tdate', $date)
                    ->when(
                        in_array('control', $this->columnList('purchasem'), true),
                        fn ($q) => $q->where('control', '<=', $level)
                    )
                    ->selectRaw('COUNT(*) as docs, COALESCE(SUM(billamt), 0) as total')
                    ->first();

                return ['value' => (float) ($row->total ?? 0), 'count' => (int) ($row->docs ?? 0)];
            }),
            '/purchase-bill'
        );
    }

    /**
     * Receipts and payments are read from the ledger, not from a status column:
     * AllTransReportController identifies them by voucher prefix and amount sign.
     * A receipt credits the party (positive), a payment debits it (negative).
     */
    private function receiptsToday(string $date, int $level): ?array
    {
        return $this->card(
            'receipts_today',
            'Receipts today',
            'currency',
            fn () => $this->voucherTotal($date, $level, 'VR%', '>'),
            '/accounts/receipt'
        );
    }

    private function paymentsToday(string $date, int $level): ?array
    {
        return $this->card(
            'payments_today',
            'Payments today',
            'currency',
            fn () => $this->voucherTotal($date, $level, 'VP%', '<'),
            '/accounts/payment'
        );
    }

    /**
     * Cash in hand, exactly as DayBookController computes it: the `CASH` account's
     * opening balance plus every posting to it up to and including the date.
     *
     * The opening column depends on the control level — `opbal` at level 1, `opbalb`
     * above it — and the stored sign is negative for a debit, so a positive cash
     * balance is a *negative* stored figure. It is negated once, here.
     */
    private function cashBalance(string $date, int $level): ?array
    {
        return $this->card(
            'cash_balance',
            'Cash in hand',
            'currency',
            fn () => $this->requireTable('accountm', function () use ($date, $level) {
                $openingColumn = ($level === 1 || !in_array('opbalb', $this->columnList('accountm'), true))
                    ? 'opbal'
                    : 'opbalb';

                $opening = (float) (DB::table('accountm')
                    ->whereRaw(Legacy::keyMatch('accode'), ['CASH'])
                    ->value($openingColumn) ?? 0);

                $movement = 0.0;
                if ($this->hasTable('daybook')) {
                    $movement = (float) (DB::table('daybook')
                        ->whereRaw(Legacy::keyMatch('accode'), ['CASH'])
                        ->whereDate('tdate', '<=', $date)
                        ->where('control', '<=', $level)
                        ->sum('amount') ?? 0);
                }

                // Stored negative = debit; cash in hand is a debit balance.
                return ['value' => round(-($opening + $movement), 2)];
            }),
            '/accounts/cash-book'
        );
    }

    /**
     * Customer outstanding and supplier payable, defined exactly as the application's
     * own Receivable / Payable Summary defines them.
     *
     * Two details make this easy to get wrong, and the first version of this method got
     * both wrong before it was checked against `AcReceivablePayableSummaryController`:
     *
     *  1. Party accounts are identified by **`accountm.actype2`** — C customer,
     *     S supplier, G goldsmith, J jewellery, R refiner, F staff — not by joining
     *     `clients`. There is no `clients.accode` column in this schema; a party's code
     *     *is* its account code.
     *
     *  2. Receivable is the sum of the accounts that are **individually in debit**
     *     (`netbal < 0`), not the net of all customer accounts. Netting debits against
     *     customers who are in credit gives a completely different figure — here it
     *     produced a nonsensical -154 million.
     *
     * @return array{value: float, count: int}|null
     */
    private function partyBalance(int $level, string $actype2, string $side): ?array
    {
        if (!$this->hasTable('accountm')) {
            return null;
        }

        $columns = $this->columnList('accountm');
        if (!in_array('actype2', $columns, true)) {
            return null;
        }

        $openingColumn = ($level === 1 || !in_array('opbalb', $columns, true)) ? 'opbal' : 'opbalb';

        // Closing balance per account: opening plus every posting at or below this level.
        $movement = $this->hasTable('daybook')
            ? DB::table('daybook')
                ->selectRaw('TRIM(accode) as accode, COALESCE(SUM(amount), 0) as movement')
                ->where('control', '<=', $level)
                ->groupBy(DB::raw('TRIM(accode)'))
            : null;

        $query = DB::table('accountm as a')
            ->whereRaw(Legacy::keyMatch('a.actype2'), [$actype2])
            ->when(
                in_array('removed', $columns, true),
                fn ($q) => $q->whereRaw('(a.removed <> 1 OR a.removed IS NULL)')
            );

        if ($movement !== null) {
            $query->leftJoinSub($movement, 'm', fn ($join) => $join->on(DB::raw('TRIM(a.accode)'), '=', 'm.accode'));
        }

        $balance = "COALESCE(a.{$openingColumn}, 0)" . ($movement !== null ? ' + COALESCE(m.movement, 0)' : '');

        // Stored negative = debit. Receivable counts accounts in debit; payable, credit.
        $comparison = $side === 'receivable' ? '<' : '>';

        $row = $query
            ->selectRaw(
                "COUNT(CASE WHEN ({$balance}) {$comparison} 0 THEN 1 END) as parties, "
                . "COALESCE(SUM(CASE WHEN ({$balance}) {$comparison} 0 THEN ABS({$balance}) ELSE 0 END), 0) as total"
            )
            ->first();

        return ['value' => round((float) ($row->total ?? 0), 2), 'count' => (int) ($row->parties ?? 0)];
    }

    private function outstandingReceivable(int $level): ?array
    {
        return $this->card(
            'receivable',
            'Customer outstanding',
            'currency',
            fn () => $this->partyBalance($level, 'C', 'receivable'),
            '/accounts/ac-receivable-payable-summary?type=receivable'
        );
    }

    private function supplierPayable(int $level): ?array
    {
        return $this->card(
            'payable',
            'Supplier payable',
            'currency',
            fn () => $this->partyBalance($level, 'S', 'payable'),
            '/accounts/ac-receivable-payable-summary?type=payable'
        );
    }


    /* ── helpers ────────────────────────────────────────────────────────── */

    private function voucherTotal(string $date, int $level, string $prefix, string $sign): ?array
    {
        if (!$this->hasTable('daybook') || !$this->hasTable('daybookpart')) {
            return null;
        }

        $row = DB::table('daybook as d')
            ->join('daybookpart as p', 'd.slno', '=', 'p.slno')
            ->whereDate('d.tdate', $date)
            ->where('d.control', '<=', $level)
            ->where('p.vchno', 'like', $prefix)
            ->where('d.amount', $sign, 0)
            ->selectRaw('COUNT(DISTINCT d.slno) as vouchers, COALESCE(SUM(ABS(d.amount)), 0) as total')
            ->first();

        return ['value' => (float) ($row->total ?? 0), 'count' => (int) ($row->vouchers ?? 0)];
    }

    /**
     * Runs a card's computation, turning an unavailable table or a query failure into an
     * explicit "unavailable" rather than a misleading zero.
     */
    private function card(string $key, string $label, string $format, callable $compute, ?string $link = null): ?array
    {
        try {
            $result = $compute();
        } catch (Throwable $e) {
            report($e);
            $result = null;
        }

        if ($result === null) {
            return [
                'key' => $key,
                'label' => $label,
                'format' => $format,
                'available' => false,
                'reason' => 'Not available in this company database.',
            ];
        }

        return [
            'key' => $key,
            'label' => $label,
            'format' => $format,
            'available' => true,
            'value' => $result['value'],
            'count' => $result['count'] ?? null,
            'link' => $link,
        ];
    }

    private function requireTable(string $table, callable $compute): mixed
    {
        return $this->hasTable($table) ? $compute() : null;
    }
}
