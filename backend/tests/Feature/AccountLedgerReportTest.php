<?php

namespace Tests\Feature;

use App\Http\Controllers\AccountLedgerController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ReflectionClass;
use Tests\TestCase;
use Throwable;

/**
 * Account ledger — correctness guard for the batched source-document lookup.
 *
 * `resolveDocumentUrl()` used to run up to five point queries per row (10,394 queries
 * for 2,614 rows on one month of the production data). Those five are now done once for
 * the whole page. These tests re-derive the original per-row answer from its own SQL and
 * compare it against what the batched index returns, so the optimisation cannot drift.
 */
class AccountLedgerReportTest extends TestCase
{
    /** Tables the index covers, and the columns the original lookups read. */
    private const SOURCES = [
        'salesm' => ['slno', 'billno'],
        'salesrm' => ['slno'],
        'purchasem' => ['slno', 'docno', 'pr', 'note'],
        'purchaserm' => ['slno', 'docno'],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        try {
            if (!Schema::hasTable('daybook')) {
                $this->markTestSkipped('Legacy schema not present (table `daybook`).');
            }
        } catch (Throwable $e) {
            $this->markTestSkipped('No database connection: ' . $e->getMessage());
        }
    }

    public function test_batched_document_index_matches_the_original_per_row_lookups(): void
    {
        $slnos = DB::table('daybook')
            ->whereNotNull('slno')
            ->where('slno', '>', 0)
            ->distinct()
            ->limit(400)
            ->pluck('slno')
            ->map(fn ($v) => (int) $v)
            ->all();

        if ($slnos === []) {
            $this->markTestSkipped('No daybook rows to compare.');
        }

        $controller = new AccountLedgerController();
        $index = $this->primeAndRead($controller, $slnos);

        foreach (self::SOURCES as $table => $columns) {
            if (!Schema::hasTable($table)) {
                $this->assertSame([], $index[$table], "Index for missing table `{$table}` should be empty.");
                continue;
            }

            foreach ($slnos as $slno) {
                // The original lookup, re-derived rather than imported.
                $expected = DB::table($table)->where('slno', $slno)->first($columns);
                $actual = $index[$table][$slno] ?? null;

                $this->assertSame(
                    $expected === null,
                    $actual === null,
                    "Existence differs for {$table}.slno = {$slno}."
                );

                if ($expected !== null) {
                    foreach ($columns as $column) {
                        $this->assertSame(
                            (string) ($expected->{$column} ?? ''),
                            (string) ($actual->{$column} ?? ''),
                            "{$table}.{$column} differs for slno {$slno}."
                        );
                    }
                }
            }
        }
    }

    /**
     * The expense-voucher entry is a *filtered* view of `purchasem`, not the whole
     * table — only rows whose note is exactly 'Expense Voucher'. Merging the two would
     * send every purchase row to the expense screen.
     */
    public function test_expense_voucher_index_only_holds_expense_rows(): void
    {
        if (!Schema::hasTable('purchasem')) {
            $this->markTestSkipped('Table `purchasem` not present.');
        }

        $slnos = DB::table('purchasem')->limit(300)->pluck('slno')->map(fn ($v) => (int) $v)->all();
        if ($slnos === []) {
            $this->markTestSkipped('No purchase rows to compare.');
        }

        $index = $this->primeAndRead(new AccountLedgerController(), $slnos);

        $expected = DB::table('purchasem')
            ->whereIn('slno', $slnos)
            ->whereRaw("TRIM(COALESCE(note, '')) = ?", ['Expense Voucher'])
            ->pluck('slno')
            ->map(fn ($v) => (int) $v)
            ->sort()
            ->values()
            ->all();

        $actual = array_values(array_map('intval', array_keys($index['expense'])));
        sort($actual);

        $this->assertSame($expected, $actual, 'The expense-voucher index does not match the note filter.');
    }

    /** A ledger page with no rows must not issue a lookup at all. */
    public function test_priming_with_no_rows_issues_no_queries(): void
    {
        $controller = new AccountLedgerController();

        $count = 0;
        DB::listen(function () use (&$count): void {
            $count++;
        });

        $this->primeAndRead($controller, []);

        $this->assertSame(0, $count, 'Priming an empty page should not query the database.');
    }

    /** @param list<int> $slnos */
    private function primeAndRead(AccountLedgerController $controller, array $slnos): array
    {
        $reflection = new ReflectionClass($controller);

        $prime = $reflection->getMethod('primeDocumentIndex');
        $prime->setAccessible(true);
        $prime->invoke($controller, $slnos);

        $property = $reflection->getProperty('documentIndex');
        $property->setAccessible(true);

        return $property->getValue($controller);
    }
}
