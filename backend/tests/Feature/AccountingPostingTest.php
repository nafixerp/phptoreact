<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use Throwable;

/**
 * The accounting invariants.
 *
 * These are asserted against the *existing* data rather than against postings this test
 * creates, and that is deliberate: they are the properties the ledger must hold whichever
 * system wrote it. If a migration ever breaks a posting rule, one of these fails.
 *
 * The conventions under test are documented in `docs/accounting-posting-logic.md`:
 *
 *   • `daybook.amount` — **negative is a debit, positive is a credit**
 *   • every `slno` group sums to **zero**
 *   • `accountm.opbal` follows the same sign convention
 *   • the active opening column is `opbal` at control level 1, `opbalb` above it
 *   • a sale posts to `RS`, a purchase to `EP`, and a residual goes to `ROUND`
 *   • receipts carry a `VR` voucher prefix, payments `VP`, journals `JL`
 */
class AccountingPostingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        try {
            if (!Schema::hasTable('daybook') || !Schema::hasTable('daybookpart')) {
                $this->markTestSkipped('Legacy schema not present.');
            }
        } catch (Throwable $e) {
            $this->markTestSkipped('No database connection: ' . $e->getMessage());
        }
    }

    /** The invariant everything else rests on. */
    public function test_every_voucher_balances_to_zero(): void
    {
        $unbalanced = DB::table('daybook')
            ->selectRaw('slno, ROUND(SUM(amount), 2) as difference')
            ->groupBy('slno')
            ->havingRaw('ROUND(SUM(amount), 2) <> 0')
            ->limit(20)
            ->get();

        $this->assertSame(
            [],
            $unbalanced->map(fn ($r) => ['slno' => (int) $r->slno, 'difference' => (float) $r->difference])->all(),
            'These vouchers do not sum to zero. Each is a posting that was left incomplete.'
        );
    }

    public function test_the_ledger_as_a_whole_balances(): void
    {
        $row = DB::table('daybook')->selectRaw(
            'COALESCE(SUM(CASE WHEN amount < 0 THEN -amount END), 0) as debit,
             COALESCE(SUM(CASE WHEN amount > 0 THEN  amount END), 0) as credit'
        )->first();

        $this->assertEqualsWithDelta(
            (float) $row->debit,
            (float) $row->credit,
            0.01,
            'Total debit must equal total credit.'
        );
    }

    public function test_every_posting_names_an_account_that_exists(): void
    {
        if (!Schema::hasTable('accountm')) {
            $this->markTestSkipped('Table `accountm` not present.');
        }

        $orphans = DB::table('daybook as d')
            ->leftJoin('accountm as a', DB::raw('TRIM(d.accode)'), '=', DB::raw('TRIM(a.accode)'))
            ->whereNull('a.accode')
            ->whereRaw("TRIM(COALESCE(d.accode, '')) <> ''")
            ->distinct()
            ->limit(20)
            ->pluck('d.accode')
            ->map(fn ($c) => trim((string) $c))
            ->all();

        $this->assertSame([], $orphans, 'These posted account codes have no row in accountm.');
    }

    public function test_every_posting_has_a_voucher_header(): void
    {
        $orphans = DB::table('daybook as d')
            ->leftJoin('daybookpart as p', 'd.slno', '=', 'p.slno')
            ->whereNull('p.slno')
            ->distinct()
            ->limit(20)
            ->pluck('d.slno')
            ->map(fn ($s) => (int) $s)
            ->all();

        $this->assertSame([], $orphans, 'These slno groups have legs but no daybookpart header.');
    }

    /**
     * A receipt debits cash or bank and credits the party, so its legs must carry both
     * signs. A voucher with legs on only one side is not a receipt; it is a mistake.
     */
    public function test_receipt_vouchers_have_legs_on_both_sides(): void
    {
        $this->assertVoucherHasBothSides('VR%', 'receipt');
    }

    public function test_payment_vouchers_have_legs_on_both_sides(): void
    {
        $this->assertVoucherHasBothSides('VP%', 'payment');
    }

    public function test_journal_vouchers_have_legs_on_both_sides(): void
    {
        $this->assertVoucherHasBothSides('JL%', 'journal');
    }

    /**
     * Sales post to the `RS` head. Its balance must be a credit — sales increase income —
     * so the sum of its postings is positive under this schema's sign convention.
     */
    public function test_the_sales_account_carries_a_credit_balance(): void
    {
        $total = (float) DB::table('daybook')->whereRaw('UPPER(TRIM(accode)) = ?', ['RS'])->sum('amount');

        if ($total === 0.0) {
            $this->markTestSkipped('No postings to the RS sales account in this database.');
        }

        $this->assertGreaterThan(
            0,
            $total,
            'Sales (RS) should net to a credit. A debit balance means the sign convention has been inverted somewhere.'
        );
    }

    /** Purchases post to `EP`, which must net to a debit. */
    public function test_the_purchase_account_carries_a_debit_balance(): void
    {
        $total = (float) DB::table('daybook')->whereRaw('UPPER(TRIM(accode)) = ?', ['EP'])->sum('amount');

        if ($total === 0.0) {
            $this->markTestSkipped('No postings to the EP purchase account in this database.');
        }

        $this->assertLessThan(
            0,
            $total,
            'Purchases (EP) should net to a debit.'
        );
    }

    /**
     * The round-off head absorbs the residual after a document is posted, so its
     * individual entries must be small. A large one means a real difference was papered
     * over rather than a rounding remainder absorbed.
     */
    public function test_round_off_entries_are_small(): void
    {
        $large = DB::table('daybook')
            ->whereRaw('UPPER(TRIM(accode)) = ?', ['ROUND'])
            ->whereRaw('ABS(amount) > ?', [10])
            ->selectRaw('slno, tdate, amount')
            ->limit(10)
            ->get();

        if (DB::table('daybook')->whereRaw('UPPER(TRIM(accode)) = ?', ['ROUND'])->doesntExist()) {
            $this->markTestSkipped('No round-off postings in this database.');
        }

        $this->assertSame(
            [],
            $large->map(fn ($r) => ['slno' => (int) $r->slno, 'amount' => (float) $r->amount])->all(),
            'A round-off entry above 10 is not a rounding remainder — it is a difference that was absorbed.'
        );
    }

    /**
     * Every sales bill that carries an amount must have ledger postings.
     *
     * A bill in `salesm` with no `daybook` rows is invisible to every accounting report —
     * the condition `AccountLedgerController::repairSalesLedger()` exists to fix.
     *
     * Two cases are legitimately excluded, and finding out which is which is most of the
     * value of this test:
     *
     *   • `status = 0` — a cancelled bill, whose postings were reversed on cancellation.
     *   • **zero-amount bills** — a document number was allocated and nothing was entered.
     *     The supplied production database has one (`2627-00641`, 19 April 2026): no
     *     amount, no detail lines, no postings. Nothing was lost; nothing was ever
     *     entered. Excluding these keeps the assertion about *lost* postings rather than
     *     about abandoned documents.
     */
    public function test_sales_bills_with_an_amount_have_ledger_postings(): void
    {
        if (!Schema::hasTable('salesm')) {
            $this->markTestSkipped('Table `salesm` not present.');
        }

        $unposted = DB::table('salesm as s')
            ->leftJoin('daybook as d', 's.slno', '=', 'd.slno')
            ->whereNull('d.slno')
            ->where(fn ($q) => $q->whereNull('s.status')->orWhere('s.status', '<>', 0))
            ->where(function ($q): void {
                $q->where('s.netamt', '<>', 0)->orWhere('s.billamt', '<>', 0);
            })
            ->distinct()
            ->limit(20)
            ->selectRaw('TRIM(s.billno) as billno, s.tdate, s.netamt')
            ->get();

        $this->assertSame(
            [],
            $unposted->map(fn ($r) => ['bill' => $r->billno, 'date' => $r->tdate, 'net' => (float) $r->netamt])->all(),
            "These sales bills carry an amount but have no ledger postings, so they are\n"
            . 'invisible to every accounting report. AccountLedgerController::repairSalesLedger() '
            . 'is the existing remedy.'
        );
    }

    /**
     * Blank documents — a number allocated and nothing entered — are reported rather than
     * asserted against. They are untidy, not wrong, and they consume a document number in
     * a sequence that is expected to be gapless.
     */
    public function test_blank_sales_bills_are_reported(): void
    {
        if (!Schema::hasTable('salesm') || !Schema::hasTable('salesd')) {
            $this->markTestSkipped('Sales tables not present.');
        }

        $blank = DB::table('salesm as s')
            ->leftJoin('salesd as d', 's.slno', '=', 'd.slno')
            ->whereNull('d.slno')
            ->where('s.netamt', '=', 0)
            ->where('s.billamt', '=', 0)
            ->where(fn ($q) => $q->whereNull('s.status')->orWhere('s.status', '<>', 0))
            ->count();

        // Not a failure: a blank bill breaks nothing. The assertion is that it stays rare —
        // a sudden rise would mean the numbering sequence is being burned through.
        $total = DB::table('salesm')->count();
        $this->assertLessThan(
            max(10, $total * 0.01),
            $blank,
            "There are {$blank} blank sales bills out of {$total}. Each consumed a document "
            . 'number without recording a sale; a rate above 1% suggests the entry screen is '
            . 'allocating numbers too early.'
        );
    }

    /** Control level filters every ledger query, so the values in it must be sane. */
    public function test_control_levels_are_within_the_expected_range(): void
    {
        $levels = DB::table('daybook')
            ->selectRaw('DISTINCT control')
            ->orderBy('control')
            ->pluck('control')
            ->map(fn ($c) => (int) $c)
            ->all();

        $this->assertNotEmpty($levels, 'Every posting should carry a control level.');

        foreach ($levels as $level) {
            $this->assertGreaterThanOrEqual(1, $level, 'A control level below 1 would be excluded from every report.');
            $this->assertLessThanOrEqual(9, $level);
        }
    }

    private function assertVoucherHasBothSides(string $prefix, string $label): void
    {
        $oneSided = DB::table('daybook as d')
            ->join('daybookpart as p', 'd.slno', '=', 'p.slno')
            ->where('p.vchno', 'like', $prefix)
            ->groupBy('d.slno')
            ->havingRaw('MIN(d.amount) >= 0 OR MAX(d.amount) <= 0')
            ->selectRaw('d.slno, MIN(d.amount) as lowest, MAX(d.amount) as highest')
            ->limit(10)
            ->get();

        if (DB::table('daybookpart')->where('vchno', 'like', $prefix)->doesntExist()) {
            $this->markTestSkipped("No {$label} vouchers in this database.");
        }

        $this->assertSame(
            [],
            $oneSided->map(fn ($r) => ['slno' => (int) $r->slno])->all(),
            "These {$label} vouchers have legs on only one side, so nothing was contra-posted."
        );
    }
}
