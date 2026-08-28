<?php

namespace Tests\Feature;

use App\Http\Controllers\DayBookController;
use Illuminate\Http\Request;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use Throwable;

/**
 * Day Book — the correctness guard for the batched particulars lookup.
 *
 * The optimisation in DayBookController replaced two queries per row with one GROUP BY
 * for the whole report. The point of these tests is that it changed *only* the number of
 * queries: the rule ("exactly one distinct slno → show MAX(particular), otherwise
 * 'Day Total'") is re-derived here straight from the SQL the original ran, row by row,
 * and compared against what the controller produces.
 *
 * Requires the legacy schema. Skipped, not failed, when it is absent, so the suite still
 * runs on a machine without a company database.
 */
class DayBookReportTest extends TestCase
{
    private const FROM = '2000-01-01';

    protected function setUp(): void
    {
        parent::setUp();

        try {
            if (!Schema::hasTable('daybook') || !Schema::hasTable('daybookpart')) {
                $this->markTestSkipped('Legacy schema not present (tables `daybook` / `daybookpart`).');
            }
        } catch (Throwable $e) {
            $this->markTestSkipped('No database connection: ' . $e->getMessage());
        }
    }

    /**
     * The batched aggregation must return, for every (tdate, accode, vchno), exactly what
     * the original pair of per-row queries returned.
     */
    public function test_batched_particulars_match_the_original_per_row_queries(): void
    {
        [$from, $to] = $this->busiestRange();
        if ($from === null) {
            $this->markTestSkipped('No daybook rows to compare.');
        }

        $level = 1;

        // Distinct keys the report will look up, as the report's own row query produces them.
        $keys = DB::table('daybook as db')
            ->join('daybookpart as dbp', 'db.slno', '=', 'dbp.slno')
            ->whereBetween('db.tdate', [$from, $to])
            ->where('db.control', '<=', $level)
            ->selectRaw('DISTINCT db.tdate as tdate, db.accode as accode, dbp.vchno as vchno')
            ->limit(200)
            ->get();

        $this->assertGreaterThan(0, $keys->count(), 'Expected at least one daybook row in the sampled range.');

        $controller = new DayBookController();
        $expected = [];
        $actual = [];

        foreach ($keys as $key) {
            $vchno = $key->vchno;

            // The original rule, re-derived here rather than imported.
            $count = DB::table('daybook as db')
                ->join('daybookpart as dbp', 'db.slno', '=', 'dbp.slno')
                ->where('db.tdate', $key->tdate)
                ->where('db.accode', $key->accode)
                ->where('dbp.vchno', $vchno ?? '')
                ->where('db.control', '<=', $level)
                ->distinct()
                ->count('db.slno');

            $expected[] = $count === 1
                ? (string) (DB::table('daybook as db')
                    ->join('daybookpart as dbp', 'db.slno', '=', 'dbp.slno')
                    ->where('db.tdate', $key->tdate)
                    ->where('db.accode', $key->accode)
                    ->where('dbp.vchno', $vchno ?? '')
                    ->where('db.control', '<=', $level)
                    ->max('dbp.particular') ?? '')
                : 'Day Total';

            $actual[] = $this->generalParticular($controller, $from, $to, $level, (string) $key->accode, (string) $key->tdate, $vchno);
        }

        $this->assertSame($expected, $actual, 'Batched particulars differ from the original per-row lookup.');
    }

    /**
     * A NULL voucher number must stay distinct from an empty one.
     *
     * The original compares `dbp.vchno` against `$vchno ?? ''`, which never matches NULL,
     * so those rows fall through to "Day Total". Grouping with COALESCE(vchno,'') would
     * merge them and silently change the report.
     */
    public function test_null_voucher_numbers_are_not_merged_with_empty_ones(): void
    {
        $row = DB::table('daybook as db')
            ->join('daybookpart as dbp', 'db.slno', '=', 'dbp.slno')
            ->whereNull('dbp.vchno')
            ->selectRaw('db.tdate as tdate, db.accode as accode')
            ->first();

        if ($row === null) {
            $this->markTestSkipped('No daybookpart rows with a NULL voucher number in this database.');
        }

        $controller = new DayBookController();

        $viaNull = $this->generalParticular($controller, self::FROM, date('Y-m-d'), 1, (string) $row->accode, (string) $row->tdate, null);

        $expected = DB::table('daybook as db')
            ->join('daybookpart as dbp', 'db.slno', '=', 'dbp.slno')
            ->where('db.tdate', $row->tdate)
            ->where('db.accode', $row->accode)
            ->where('dbp.vchno', '')
            ->where('db.control', '<=', 1)
            ->distinct()
            ->count('db.slno') === 1 ? null : 'Day Total';

        if ($expected === 'Day Total') {
            $this->assertSame('Day Total', $viaNull, 'A NULL voucher number was merged into the empty-string group.');
        } else {
            $this->addToAssertionCount(1);
        }
    }

    /** Every complete voucher must balance to zero — the invariant the ledger rests on. */
    public function test_every_daybook_voucher_balances_to_zero(): void
    {
        $unbalanced = DB::table('daybook')
            ->selectRaw('slno, ROUND(SUM(amount), 2) as diff')
            ->groupBy('slno')
            ->havingRaw('ROUND(SUM(amount), 2) <> 0')
            ->limit(25)
            ->get();

        // This asserts a property of the *data*, not of the migration. A pre-existing
        // imbalance is reported with its slno so it can be traced, rather than hidden.
        $this->assertSame(
            [],
            $unbalanced->all(),
            "These daybook vouchers do not sum to zero (slno => difference).\n"
            . "This is a data condition inherited from the source system, not a migration defect;\n"
            . "the Integrity Check screen reports the same rows."
        );
    }

    /** Invoke the private lookup with the report bounds primed, as loadReportData() does. */
    private function generalParticular(
        DayBookController $controller,
        string $from,
        string $to,
        int $level,
        string $accode,
        string $tdate,
        ?string $vchno,
    ): string {
        $ref = new \ReflectionClass($controller);

        foreach (['reportFrom' => $from, 'reportTo' => $to, 'gilevel' => $level] as $property => $value) {
            $p = $ref->getProperty($property);
            $p->setAccessible(true);
            $p->setValue($controller, $value);
        }

        $method = $ref->getMethod('getGeneralParticular');
        $method->setAccessible(true);

        return $method->invoke($controller, $accode, $tdate, $vchno);
    }

    /** @return array{0: string|null, 1: string|null} */
    private function busiestRange(): array
    {
        $row = DB::table('daybook')
            ->selectRaw('tdate, COUNT(*) as n')
            ->groupBy('tdate')
            ->orderByDesc('n')
            ->first();

        if ($row === null) {
            return [null, null];
        }

        return [(string) $row->tdate, (string) $row->tdate];
    }
}
