<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes for the date-ranged accounting reports (§96).
 *
 * `daybook` carried indexes on `accode` and `slno` only. Every report that scans a date
 * range — day book, cash book, bank book, journal, all-transactions, the financial
 * statements — filters on `tdate`, and the Day Book's Form 1 additionally runs a
 * correlated subquery keyed on (`tdate`, `accode`, `vchno`).
 *
 * Measured on the production dump (27,357 `daybook` rows, one-month range, Form 1):
 *
 *   before   26.4 s wall, 25.5 s in SQL
 *   after     0.5 s wall,  0.44 s in SQL
 *
 * with a byte-identical result set (see DayBookReportTest). These are additive: no
 * existing index is dropped, no column changes, and nothing about the queries themselves
 * is altered.
 */
return new class extends Migration
{
    /** @var list<array{table: string, name: string, columns: string}> */
    private array $indexes = [
        // Day Book Form 1's correlated subquery, and any per-account date lookup.
        ['table' => 'daybook', 'name' => 'idx_daybook_tdate_accode', 'columns' => '`tdate`, `accode`'],
        // The date-range + control-level filter shared by every ledger report.
        ['table' => 'daybook', 'name' => 'idx_daybook_tdate_control', 'columns' => '`tdate`, `control`'],
        // Sales / purchase registers and the daybook particulars ranges.
        ['table' => 'salesm', 'name' => 'idx_salesm_tdate_control', 'columns' => '`tdate`, `control`'],
        ['table' => 'purchasem', 'name' => 'idx_purchasem_tdate_control', 'columns' => '`tdate`, `control`'],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $index) {
            if (!Schema::hasTable($index['table']) || $this->indexExists($index['table'], $index['name'])) {
                continue;
            }

            foreach (explode(',', str_replace('`', '', $index['columns'])) as $column) {
                if (!Schema::hasColumn($index['table'], trim($column))) {
                    continue 2;   // a deployment without this column — skip the index
                }
            }

            DB::statement("CREATE INDEX `{$index['name']}` ON `{$index['table']}` ({$index['columns']})");
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $index) {
            if (Schema::hasTable($index['table']) && $this->indexExists($index['table'], $index['name'])) {
                DB::statement("DROP INDEX `{$index['name']}` ON `{$index['table']}`");
            }
        }
    }

    private function indexExists(string $table, string $name): bool
    {
        return DB::table('information_schema.STATISTICS')
            ->whereRaw('TABLE_SCHEMA = DATABASE()')
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $name)
            ->exists();
    }
};
