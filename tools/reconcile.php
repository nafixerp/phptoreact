<?php

/**
 * Migration reconciliation (§53, §54, §67).
 *
 * Takes a fingerprint of a company database — row counts, ledger balance, trial balance,
 * control totals, stock and referential integrity — and compares two of them.
 *
 *   php tools/reconcile.php --before                      # writes before.json
 *   php tools/reconcile.php --after --baseline before.json
 *   php tools/reconcile.php --check                       # integrity only, no baseline
 *
 * Options:
 *   --database=NAME   company database to inspect (default: DB_DATABASE from .env)
 *   --out=FILE        where to write the snapshot (default: before.json / after.json)
 *   --baseline=FILE   snapshot to compare against
 *   --tolerance=0.01  rupee tolerance for money comparisons
 *
 * Exit codes: 0 all checks passed · 1 a difference or integrity failure · 2 bad usage.
 */

require __DIR__ . '/../backend/vendor/autoload.php';
$app = require __DIR__ . '/../backend/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$options = getopt('', ['before', 'after', 'check', 'database::', 'out::', 'baseline::', 'tolerance::']);

$mode = match (true) {
    isset($options['before']) => 'before',
    isset($options['after']) => 'after',
    isset($options['check']) => 'check',
    default => null,
};

if ($mode === null) {
    fwrite(STDERR, "Usage: php tools/reconcile.php --before|--after|--check [--database=NAME] [--baseline=FILE] [--out=FILE]\n");
    exit(2);
}

$tolerance = (float) ($options['tolerance'] ?? 0.01);

if (!empty($options['database'])) {
    Config::set('database.connections.mysql.database', $options['database']);
    DB::purge('mysql');
    DB::reconnect('mysql');
}

$database = DB::connection('mysql')->getDatabaseName();
line("Database: {$database}");
line('');

/* ── snapshot ─────────────────────────────────────────────────────────────── */

$snapshot = [
    'database' => $database,
    'taken_at' => date('c'),
    'tables' => tableCounts(),
    'financial' => financialTotals(),
    'monthly' => monthlyControlTotals(),
    'stock' => stockTotals(),
];

$integrity = integrityChecks();

/* ── report ───────────────────────────────────────────────────────────────── */

$failures = 0;

line('── Integrity ' . str_repeat('─', 52));
foreach ($integrity as $check) {
    $ok = $check['count'] === 0;
    if (!$ok) {
        $failures++;
    }
    line(sprintf('%-4s %-46s %s', $ok ? 'ok' : 'FAIL', $check['label'], number_format($check['count'])));
    foreach (array_slice($check['sample'], 0, 5) as $sample) {
        line('       ' . json_encode($sample));
    }
}

line('');
line('── Financial ' . str_repeat('─', 52));
foreach ($snapshot['financial'] as $key => $value) {
    line(sprintf('     %-46s %18s', $key, is_float($value) ? number_format($value, 2) : $value));
}

if ($mode !== 'check') {
    $out = $options['out'] ?? ($mode . '.json');
    file_put_contents($out, json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    line('');
    line("Snapshot written to {$out}");
}

if ($mode === 'after') {
    $baselineFile = $options['baseline'] ?? 'before.json';
    if (!is_file($baselineFile)) {
        fwrite(STDERR, "Baseline not found: {$baselineFile}\n");
        exit(2);
    }

    $baseline = json_decode(file_get_contents($baselineFile), true);
    line('');
    line('── Compared with ' . $baselineFile . ' ' . str_repeat('─', max(1, 36 - strlen($baselineFile))));

    $failures += compareSection('Row count', $baseline['tables'] ?? [], $snapshot['tables'], 0);
    $failures += compareSection('Financial', $baseline['financial'] ?? [], $snapshot['financial'], $tolerance);
    $failures += compareSection('Monthly total', $baseline['monthly'] ?? [], $snapshot['monthly'], $tolerance);
    $failures += compareSection('Stock', $baseline['stock'] ?? [], $snapshot['stock'], 0.001);
}

line('');
if ($failures === 0) {
    line('PASS — nothing moved that should not have.');
    exit(0);
}

line("FAIL — {$failures} difference(s) or integrity failure(s). Investigate before proceeding.");
exit(1);

/* ── checks ───────────────────────────────────────────────────────────────── */

function tableCounts(): array
{
    $counts = [];
    foreach (DB::select('SHOW TABLES') as $row) {
        $table = (string) array_values((array) $row)[0];
        try {
            $counts[$table] = (int) DB::table($table)->count();
        } catch (Throwable $e) {
            $counts[$table] = -1;   // unreadable — reported as a difference
        }
    }
    ksort($counts);

    return $counts;
}

/**
 * The figures a business would notice moving.
 *
 * Sign convention throughout: `daybook.amount` negative = debit, positive = credit
 * (docs/accounting-posting-logic.md).
 */
function financialTotals(): array
{
    $out = [];

    if (Schema::hasTable('daybook')) {
        $row = DB::table('daybook')->selectRaw(
            'COALESCE(SUM(amount), 0)                                   as net,
             COALESCE(SUM(CASE WHEN amount < 0 THEN -amount END), 0)    as debit,
             COALESCE(SUM(CASE WHEN amount > 0 THEN  amount END), 0)    as credit,
             COUNT(*)                                                    as legs,
             COUNT(DISTINCT slno)                                        as vouchers'
        )->first();

        $out['daybook.total_debit'] = round((float) $row->debit, 2);
        $out['daybook.total_credit'] = round((float) $row->credit, 2);
        $out['daybook.net (must be 0)'] = round((float) $row->net, 2);
        $out['daybook.legs'] = (int) $row->legs;
        $out['daybook.vouchers'] = (int) $row->vouchers;
    }

    if (Schema::hasTable('accountm')) {
        $row = DB::table('accountm')->selectRaw(
            'COALESCE(SUM(CASE WHEN opbal < 0 THEN -opbal END), 0) as opening_debit,
             COALESCE(SUM(CASE WHEN opbal > 0 THEN  opbal END), 0) as opening_credit,
             COUNT(*)                                              as accounts'
        )->first();

        $out['accountm.opening_debit'] = round((float) $row->opening_debit, 2);
        $out['accountm.opening_credit'] = round((float) $row->opening_credit, 2);
        $out['accountm.accounts'] = (int) $row->accounts;
    }

    // Cash in hand, as DayBookController computes it.
    if (Schema::hasTable('accountm') && Schema::hasTable('daybook')) {
        $opening = (float) (DB::table('accountm')->whereRaw('UPPER(TRIM(accode)) = ?', ['CASH'])->value('opbal') ?? 0);
        $movement = (float) (DB::table('daybook')->whereRaw('UPPER(TRIM(accode)) = ?', ['CASH'])->where('control', '<=', 1)->sum('amount') ?? 0);
        $out['cash_in_hand'] = round(-($opening + $movement), 2);
    }

    // Receivable / payable, as AcReceivablePayableSummaryController defines them: accounts
    // individually in debit / credit, keyed on actype2 — not the net of the group.
    foreach (['C' => 'receivable', 'S' => 'payable'] as $actype2 => $label) {
        $value = partyBalance($actype2, $label);
        if ($value !== null) {
            $out["{$label}.total"] = $value['total'];
            $out["{$label}.parties"] = $value['parties'];
        }
    }

    foreach ([
        'salesm' => ['sales', 'netamt'],
        'purchasem' => ['purchases', 'billamt'],
        'salesrm' => ['sales_returns', null],
        'purchaserm' => ['purchase_returns', null],
    ] as $table => [$label, $amountColumn]) {
        if (!Schema::hasTable($table)) {
            continue;
        }

        $out["{$label}.documents"] = (int) DB::table($table)->count();

        if ($amountColumn !== null && Schema::hasColumn($table, $amountColumn)) {
            $out["{$label}.total"] = round((float) DB::table($table)->sum($amountColumn), 2);
        }
    }

    return $out;
}

function partyBalance(string $actype2, string $side): ?array
{
    if (!Schema::hasTable('accountm') || !Schema::hasColumn('accountm', 'actype2')) {
        return null;
    }

    $movement = Schema::hasTable('daybook')
        ? DB::table('daybook')
            ->selectRaw('TRIM(accode) as accode, COALESCE(SUM(amount), 0) as movement')
            ->where('control', '<=', 1)
            ->groupBy(DB::raw('TRIM(accode)'))
        : null;

    $query = DB::table('accountm as a')->whereRaw('UPPER(TRIM(COALESCE(a.actype2, ""))) = ?', [$actype2]);

    if ($movement !== null) {
        $query->leftJoinSub($movement, 'm', fn ($join) => $join->on(DB::raw('TRIM(a.accode)'), '=', 'm.accode'));
    }

    $balance = 'COALESCE(a.opbal, 0)' . ($movement !== null ? ' + COALESCE(m.movement, 0)' : '');
    $comparison = $side === 'receivable' ? '<' : '>';

    $row = $query->selectRaw(
        "COUNT(CASE WHEN ({$balance}) {$comparison} 0 THEN 1 END) as parties,
         COALESCE(SUM(CASE WHEN ({$balance}) {$comparison} 0 THEN ABS({$balance}) ELSE 0 END), 0) as total"
    )->first();

    return ['total' => round((float) $row->total, 2), 'parties' => (int) $row->parties];
}

/** Sales and purchase control totals per month, so a difference can be located in time. */
function monthlyControlTotals(): array
{
    $out = [];

    foreach ([
        'salesm' => ['sales', 'netamt', 'staxamt'],
        'purchasem' => ['purchases', 'billamt', null],
    ] as $table => [$label, $amountColumn, $taxColumn]) {
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'tdate')) {
            continue;
        }

        $select = "DATE_FORMAT(tdate, '%Y-%m') as period, COUNT(*) as documents";
        if ($amountColumn && Schema::hasColumn($table, $amountColumn)) {
            $select .= ", COALESCE(SUM({$amountColumn}), 0) as amount";
        }
        if ($taxColumn && Schema::hasColumn($table, $taxColumn)) {
            $select .= ", COALESCE(SUM({$taxColumn}), 0) as tax";
        }

        foreach (DB::table($table)->selectRaw($select)->whereNotNull('tdate')->groupBy('period')->get() as $row) {
            $out["{$label}.{$row->period}.documents"] = (int) $row->documents;
            if (isset($row->amount)) {
                $out["{$label}.{$row->period}.amount"] = round((float) $row->amount, 2);
            }
            if (isset($row->tax)) {
                $out["{$label}.{$row->period}.tax"] = round((float) $row->tax, 2);
            }
        }
    }

    ksort($out);

    return $out;
}

function stockTotals(): array
{
    $out = [];

    if (Schema::hasTable('items')) {
        $row = DB::table('items')->selectRaw(
            'COALESCE(SUM(qty), 0) as qty, COALESCE(SUM(weight), 0) as weight, COALESCE(SUM(stonewgt), 0) as stone'
        )->first();

        $out['items.qty'] = round((float) $row->qty, 3);
        $out['items.weight'] = round((float) $row->weight, 3);
        $out['items.stone_weight'] = round((float) $row->stone, 3);
    }

    if (Schema::hasTable('barcode')) {
        $out['barcode.pieces'] = (int) DB::table('barcode')->count();
        if (Schema::hasColumn('barcode', 'grosswgt')) {
            $out['barcode.gross_weight'] = round((float) DB::table('barcode')->sum('grosswgt'), 3);
        }
    }

    return $out;
}

/**
 * Integrity checks. Each must return zero rows; a non-zero result is reported with a
 * sample so it can be traced. These replace the foreign keys the schema does not declare.
 */
function integrityChecks(): array
{
    $checks = [];

    if (Schema::hasTable('daybook')) {
        $checks[] = check(
            'Vouchers whose legs do not sum to zero',
            DB::table('daybook')
                ->selectRaw('slno, ROUND(SUM(amount), 2) as difference')
                ->groupBy('slno')
                ->havingRaw('ROUND(SUM(amount), 2) <> 0')
        );

        if (Schema::hasTable('accountm')) {
            $checks[] = check(
                'Postings to an account that does not exist',
                DB::table('daybook as d')
                    ->leftJoin('accountm as a', DB::raw('TRIM(d.accode)'), '=', DB::raw('TRIM(a.accode)'))
                    ->whereNull('a.accode')
                    ->whereRaw("TRIM(COALESCE(d.accode, '')) <> ''")
                    ->selectRaw('DISTINCT TRIM(d.accode) as accode')
            );
        }

        if (Schema::hasTable('daybookpart')) {
            $checks[] = check(
                'Ledger legs with no voucher header',
                DB::table('daybook as d')
                    ->leftJoin('daybookpart as p', 'd.slno', '=', 'p.slno')
                    ->whereNull('p.slno')
                    ->selectRaw('DISTINCT d.slno')
            );
        }
    }

    foreach ([
        ['salesd', 'salesm', 'Sales lines with no bill'],
        ['salesrd', 'salesrm', 'Sales-return lines with no document'],
        ['purchased', 'purchasem', 'Purchase lines with no bill'],
        ['purchaserd', 'purchaserm', 'Purchase-return lines with no document'],
        ['orderd', 'orderm', 'Order lines with no order'],
        ['smithd', 'smithm', 'Goldsmith lines with no document'],
    ] as [$detail, $master, $label]) {
        if (Schema::hasTable($detail) && Schema::hasTable($master)) {
            $checks[] = check(
                $label,
                DB::table("{$detail} as d")
                    ->leftJoin("{$master} as m", 'd.slno', '=', 'm.slno')
                    ->whereNull('m.slno')
                    ->selectRaw('DISTINCT d.slno')
            );
        }
    }

    if (Schema::hasTable('items') && Schema::hasTable('itemgrp')) {
        $checks[] = check(
            'Items in a group that does not exist',
            DB::table('items as i')
                ->leftJoin('itemgrp as g', DB::raw('TRIM(i.grpcode)'), '=', DB::raw('TRIM(g.code)'))
                ->whereNull('g.code')
                ->whereRaw("TRIM(COALESCE(i.grpcode, '')) <> ''")
                ->selectRaw('i.code, TRIM(i.grpcode) as grpcode')
        );
    }

    return $checks;
}

function check(string $label, $query): array
{
    try {
        $rows = $query->limit(50)->get();

        return ['label' => $label, 'count' => $rows->count(), 'sample' => $rows->take(5)->map(fn ($r) => (array) $r)->all()];
    } catch (Throwable $e) {
        return ['label' => $label . ' (check failed: ' . $e->getMessage() . ')', 'count' => -1, 'sample' => []];
    }
}

function compareSection(string $label, array $baseline, array $current, float $tolerance): int
{
    $differences = 0;
    $keys = array_unique(array_merge(array_keys($baseline), array_keys($current)));
    sort($keys);

    foreach ($keys as $key) {
        $before = $baseline[$key] ?? null;
        $after = $current[$key] ?? null;

        if ($before === null) {
            line(sprintf('NEW  %-14s %-40s %18s', $label, $key, format($after)));
            continue;   // a table added by this migration is expected
        }

        if ($after === null) {
            line(sprintf('GONE %-14s %-40s %18s', $label, $key, format($before)));
            $differences++;
            continue;
        }

        $same = is_numeric($before) && is_numeric($after)
            ? abs((float) $before - (float) $after) <= $tolerance
            : $before === $after;

        if (!$same) {
            line(sprintf(
                'DIFF %-14s %-40s %18s -> %s',
                $label,
                $key,
                format($before),
                format($after)
            ));
            $differences++;
        }
    }

    if ($differences === 0) {
        line(sprintf('ok   %-14s %d value(s) unchanged', $label, count($keys)));
    }

    return $differences;
}

function format(mixed $value): string
{
    return is_float($value) ? number_format($value, 2) : (string) $value;
}

function line(string $text): void
{
    fwrite(STDOUT, $text . "\n");
}
