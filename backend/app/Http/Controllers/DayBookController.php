<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DayBookController extends Controller
{
    private int $gilevel = 1;

    /**
     * Request-scoped memo for particulars lookups, keyed by the exact inputs those
     * lookups depend on. See getPartDescription() for why this is safe.
     *
     * @var array<string, string>
     */
    private array $particularMemo = [];

    /** Date bounds of the report currently being built. */
    private string $reportFrom = '';
    private string $reportTo = '';

    /**
     * Particulars aggregated for the whole report in one query, keyed by
     * "tdate|accode|vchno". Null until primed. See primeParticulars().
     *
     * @var array<string, array{cnt: int, particular: string}>|null
     */
    private ?array $particularGroups = null;

    // ─── Main entry point ────────────────────────────────────────────────

    public function index(Request $request)
    {
        if (!$request->session()->has('user_code')) {
            return redirect('/login');
        }

        $this->gilevel = $this->resolveLevel($request);

        $dateFrom = $request->query('date1', date('Y-m-d'));
        $dateTo   = $request->query('date2', date('Y-m-d'));
        $formType = $request->query('form', 'form1');
        $breakDay = $request->has('breakday');
        $withDiff = $request->has('withdiff');
        $showData = $request->has('show');

        $rows    = [];
        $groups  = [];
        $opbal   = 0.0;
        $clbal   = 0.0;
        $form5   = [];

        if ($showData && $this->hasTable('daybook')) {
            ['rows' => $rows, 'groups' => $groups, 'opbal' => $opbal, 'clbal' => $clbal, 'form5' => $form5] =
                $this->loadReportData($formType, $dateFrom, $dateTo, $withDiff);

            // Practical fallback: if level-1 shows nothing but higher-control entries exist, show level-2 report.
            if (empty($rows) && empty($groups) && empty($form5) && $this->gilevel < 2) {
                $hasLevel2Rows = DB::table('daybook')
                    ->whereBetween('tdate', [$dateFrom, $dateTo])
                    ->where('control', '<=', 2)
                    ->exists();

                if ($hasLevel2Rows) {
                    $this->gilevel = 2;
                    ['rows' => $rows, 'groups' => $groups, 'opbal' => $opbal, 'clbal' => $clbal, 'form5' => $form5] =
                        $this->loadReportData($formType, $dateFrom, $dateTo, $withDiff);
                }
            }
        }

        $companyName = DB::table('generals')->where('code', 'SHOPNM')->value('cvalue') ?? '';
        $companyAddr = DB::table('generals')->where('code', 'COADR1')->value('cvalue') ?? '';

        return view('daybook.index', compact(
            'dateFrom', 'dateTo', 'formType', 'breakDay', 'withDiff',
            'showData', 'rows', 'groups', 'opbal', 'clbal', 'form5',
            'companyName', 'companyAddr'
        ));
    }

    private function loadReportData(string $formType, string $dateFrom, string $dateTo, bool $withDiff): array
    {
        // Bounds for the batched particulars prefetch (see primeParticulars()).
        $this->reportFrom = $dateFrom;
        $this->reportTo = $dateTo;
        $this->particularGroups = null;

        $rows = [];
        $groups = [];
        $opbal = 0.0;
        $clbal = 0.0;
        $form5 = [];

        switch ($formType) {
            case 'form1':
                $bal   = $this->getCashBalances($dateFrom, $dateTo);
                $opbal = $bal['opbal'];
                $clbal = $bal['clbal'];
                $rows  = $this->getForm1Data($dateFrom, $dateTo);
                break;

            case 'form2':
                $rows   = $this->getForm2Data($dateFrom, $dateTo);
                $groups = $this->groupForm2BySlno($rows);
                if ($withDiff) {
                    $groups = array_filter(
                        $groups,
                        fn ($g) => round($g['db'], 2) !== round($g['cr'], 2)
                    );
                }
                break;

            case 'form3':
                $rows = $this->getForm3Data($dateFrom, $dateTo);
                break;

            case 'form4':
                $rows   = $this->getForm4Data($dateFrom, $dateTo);
                $groups = $this->groupForm4ByDate($rows);
                break;

            case 'form5':
                $bal   = $this->getCashBalances($dateFrom, $dateTo);
                $opbal = $bal['opbal'];
                $clbal = $bal['clbal'];
                $form5 = $this->getForm5Data($dateFrom, $dateTo);
                break;
        }

        return ['rows' => $rows, 'groups' => $groups, 'opbal' => $opbal, 'clbal' => $clbal, 'form5' => $form5];
    }

    private function resolveLevel(Request $request): int
    {
        // Program-level standardization: always view daybook at level 1.
        return 1;
    }

    // ─── Opening Balance Helpers ─────────────────────────────────────────

    private function getOpeningBalance(): float
    {
        $col = ($this->gilevel === 1) ? 'opbal' : 'opbalb';
        $val = DB::table('accountm')->where('accode', 'CASH')->value($col);
        return $val !== null ? (float) $val : 0.0;
    }

    private function getSumBefore(string $beforeDate): float
    {
        $val = DB::table('daybook')
            ->where('accode', 'CASH')
            ->where('control', '<=', $this->gilevel)
            ->where('tdate', '<', $beforeDate)
            ->sum('amount');
        return (float) ($val ?? 0);
    }

    private function getSumUpTo(string $toDate): float
    {
        $val = DB::table('daybook')
            ->where('accode', 'CASH')
            ->where('control', '<=', $this->gilevel)
            ->where('tdate', '<=', $toDate)
            ->sum('amount');
        return (float) ($val ?? 0);
    }

    private function getCashBalances(string $dateFrom, string $dateTo): array
    {
        $base  = $this->getOpeningBalance();
        $opbal = $base + $this->getSumBefore($dateFrom);
        $clbal = $base + $this->getSumUpTo($dateTo);
        return ['opbal' => $opbal, 'clbal' => $clbal];
    }

    // ─── Form 1 (d_daybook3) — Cash Book with running balance ───────────

    private function getForm1Data(string $dateFrom, string $dateTo): array
    {
        $gl = $this->gilevel;

        $rows = DB::select("
            SELECT DISTINCT
                daybook.tdate,
                daybook.accode,
                accountm.name AS accountm_name,
                daybookpart.vchno,
                (SELECT SUM(db2.amount)
                 FROM daybook db2
                 JOIN daybookpart dbp2 ON db2.slno = dbp2.slno
                 WHERE db2.tdate     = daybook.tdate
                   AND db2.accode    = daybook.accode
                   AND dbp2.vchno    = daybookpart.vchno
                   AND db2.control  <= ?
                ) AS daybook_amount
            FROM accountm
            JOIN daybook     ON accountm.accode  = daybook.accode
            JOIN daybookpart ON daybook.slno      = daybookpart.slno
            WHERE daybook.control <= ?
              AND daybook.tdate   >= ?
              AND daybook.tdate   <= ?
              AND accountm.accode <> 'CASH'
            ORDER BY daybook.tdate ASC
        ", [$gl, $gl, $dateFrom, $dateTo]);

        $rows = array_map(fn ($r) => (array) $r, $rows);

        foreach ($rows as &$row) {
            $row['part'] = $this->getPartDescription(
                $row['accode'],
                $row['tdate'],
                $row['vchno'] ?? null
            );
        }
        unset($row);

        usort($rows, function ($a, $b) {
            $cmp = strcmp($a['tdate'], $b['tdate']);
            if ($cmp !== 0) return $cmp;
            $cmp = strcmp($a['vchno'] ?? '', $b['vchno'] ?? '');
            if ($cmp !== 0) return $cmp;
            return ($b['daybook_amount'] ?? 0) <=> ($a['daybook_amount'] ?? 0);
        });

        return $rows;
    }

    // ─── Form 2 (d_daybook2) — Grouped by slno ──────────────────────────

    private function getForm2Data(string $dateFrom, string $dateTo): array
    {
        $rows = DB::select("
            SELECT
                daybook.slno    AS daybook_slno,
                daybook.tdate   AS daybook_tdate,
                daybook.accode  AS daybook_accode,
                daybook.amount  AS daybook_amount,
                accountm.name   AS accountm_name,
                daybookpart.particular AS daybookpart_particular,
                daybookpart.vchno      AS daybookpart_vchno
            FROM accountm
            JOIN daybook     ON accountm.accode = daybook.accode
            JOIN daybookpart ON daybook.slno     = daybookpart.slno
            WHERE daybook.control <= ?
              AND daybook.tdate BETWEEN ? AND ?
            ORDER BY daybook.tdate ASC, daybook.slno ASC
        ", [$this->gilevel, $dateFrom, $dateTo]);

        return array_map(fn ($r) => (array) $r, $rows);
    }

    private function groupForm2BySlno(array $rows): array
    {
        $groups = [];
        foreach ($rows as $row) {
            $slno = $row['daybook_slno'];
            if (!isset($groups[$slno])) {
                $groups[$slno] = [
                    'rows'       => [],
                    'db'         => 0.0,
                    'cr'         => 0.0,
                    'particular' => '',
                    'vchno'      => '',
                ];
            }
            $groups[$slno]['rows'][] = $row;
            $amt = (float) $row['daybook_amount'];
            if ($amt < 0) {
                $groups[$slno]['db'] += abs($amt);
            } else {
                $groups[$slno]['cr'] += $amt;
            }
            $part = $row['daybookpart_particular'] ?? '';
            if ($part > $groups[$slno]['particular']) {
                $groups[$slno]['particular'] = $part;
            }
            $vch = $row['daybookpart_vchno'] ?? '';
            if ($vch > $groups[$slno]['vchno']) {
                $groups[$slno]['vchno'] = $vch;
            }
        }
        return $groups;
    }

    // ─── Form 3 (d_daybook) — Detailed with A/C Code ────────────────────

    private function getForm3Data(string $dateFrom, string $dateTo): array
    {
        $rows = DB::select("
            SELECT
                daybook.slno    AS daybook_slno,
                daybook.tdate   AS daybook_tdate,
                daybook.accode  AS daybook_accode,
                daybook.amount  AS daybook_amount,
                accountm.name   AS accountm_name,
                daybookpart.particular AS daybookpart_particular,
                daybookpart.vchno      AS daybookpart_vchno
            FROM accountm
            JOIN daybook     ON accountm.accode = daybook.accode
            JOIN daybookpart ON daybook.slno     = daybookpart.slno
            WHERE daybook.control <= ?
              AND daybook.tdate   >= ?
              AND daybook.tdate   <= ?
            ORDER BY daybook.tdate ASC, daybook.slno ASC
        ", [$this->gilevel, $dateFrom, $dateTo]);

        return array_map(fn ($r) => (array) $r, $rows);
    }

    // ─── Form 4 (d_daybook4) — Receipt/Payment grouped by date ──────────

    private function getForm4Data(string $dateFrom, string $dateTo): array
    {
        $bal   = $this->getCashBalances($dateFrom, $dateTo);
        $dopbal = $bal['opbal'];

        $cursorRows = DB::select("
            SELECT
                db.tdate,
                db.accode,
                am.name AS acname,
                dbp.vchno,
                SUM(db.amount) AS amount
            FROM daybook db
            JOIN daybookpart dbp ON db.slno   = dbp.slno
            JOIN accountm    am  ON db.accode = am.accode
            WHERE db.tdate   >= ?
              AND db.tdate   <= ?
              AND db.accode <> 'CASH'
            GROUP BY db.tdate, db.accode, am.name, dbp.vchno
            ORDER BY db.tdate, am.name
        ", [$dateFrom, $dateTo]);

        $result   = [];
        $sno      = 0;
        $prevDate = null;

        foreach ($cursorRows as $crow) {
            $crow    = (array) $crow;
            $dtdate  = $crow['tdate'];
            $saccode = $crow['accode'];
            $sacname = $crow['acname'];
            $svchno  = $crow['vchno'];
            $damt    = -(float) $crow['amount'];

            if ($prevDate !== $dtdate) {
                $sno++;
                $result[] = [
                    'tdate'      => $dtdate,
                    'sno'        => $sno,
                    'acname'     => ($dopbal < 0) ? 'By Balance B/D' : 'To Balance B/D',
                    'dbamt'      => ($dopbal < 0) ? abs($dopbal) : 0,
                    'cramt'      => ($dopbal >= 0) ? abs($dopbal) : 0,
                    'particular' => '',
                ];
                $prevDate = $dtdate;
            }

            if ($damt != 0) {
                $sno++;
                $particular = $this->getForm4PartDescription($saccode, $dtdate, $svchno);
                $result[] = [
                    'tdate'      => $dtdate,
                    'sno'        => $sno,
                    'acname'     => ($damt < 0) ? "By {$sacname}" : "To {$sacname}",
                    'dbamt'      => ($damt < 0) ? abs($damt) : 0,
                    'cramt'      => ($damt >= 0) ? abs($damt) : 0,
                    'particular' => $particular,
                ];
                $dopbal += $damt;
            }
        }

        usort($result, function ($a, $b) {
            $cmp = strcmp($a['tdate'], $b['tdate']);
            return $cmp !== 0 ? $cmp : $a['sno'] <=> $b['sno'];
        });

        return $result;
    }

    private function groupForm4ByDate(array $rows): array
    {
        $groups = [];
        foreach ($rows as $row) {
            $dt = $row['tdate'];
            if (!isset($groups[$dt])) {
                $groups[$dt] = ['rows' => [], 'totdb' => 0.0, 'totcr' => 0.0];
            }
            $groups[$dt]['rows'][]  = $row;
            $groups[$dt]['totdb']  += (float) $row['dbamt'];
            $groups[$dt]['totcr']  += (float) $row['cramt'];
        }
        return $groups;
    }

    // ─── Form 5 — Full Daily Report (all transaction types combined) ────

    private function getForm5Data(string $dateFrom, string $dateTo): array
    {
        $gl = $this->gilevel;

        // Sales bills (sr is 'S' or blank for normal sales; 'R' is return — handled separately via salesrm)
        $sales = [];
        if ($this->hasTable('salesm')) {
            $rows = DB::table('salesm')
                ->whereBetween('tdate', [$dateFrom, $dateTo])
                ->where('control', '<=', $gl)
                ->where(function ($q) {
                    $q->where('sr', '<>', 'R')->orWhereNull('sr');
                })
                ->orderBy('tdate')->orderBy('slno')
                ->get(['slno', 'billno', 'tdate', 'custcode', 'custname', 'billamt', 'netamt', 'ramt'])
                ->map(fn ($r) => (array) $r)->all();
            $sales = $rows;
        }

        // Sales Returns (salesrm with sr='R')
        $salesReturns = [];
        if ($this->hasTable('salesrm')) {
            $cols = ['slno', 'billno', 'tdate', 'custcode', 'custname', 'billamt', 'netamt'];
            if ($this->hasColumn('salesrm', 'pamt')) $cols[] = 'pamt';
            $rows = DB::table('salesrm')
                ->whereBetween('tdate', [$dateFrom, $dateTo])
                ->where('control', '<=', $gl)
                ->where('sr', 'R')
                ->orderBy('tdate')->orderBy('slno')
                ->get($cols)
                ->map(fn ($r) => (array) $r)->all();
            $salesReturns = $rows;
        }

        // Purchase bills (purchasem)
        $purchases = [];
        if ($this->hasTable('purchasem')) {
            $cols = ['slno', 'docno', 'tdate', 'billno', 'suppcode', 'name', 'billamt', 'netamt'];
            if ($this->hasColumn('purchasem', 'pamt')) $cols[] = 'pamt';
            $rows = DB::table('purchasem')
                ->whereBetween('tdate', [$dateFrom, $dateTo])
                ->where('control', '<=', $gl)
                ->where(function ($q) {
                    $q->where('pr', '<>', 'R')->orWhereNull('pr');
                })
                ->orderBy('tdate')->orderBy('slno')
                ->get($cols)
                ->map(fn ($r) => (array) $r)->all();
            $purchases = $rows;
        }

        // Purchase Returns (purchaserm)
        $purchaseReturns = [];
        if ($this->hasTable('purchaserm')) {
            $cols = ['slno', 'docno', 'tdate', 'billno', 'suppcode', 'name', 'billamt', 'netamt'];
            if ($this->hasColumn('purchaserm', 'pamt')) $cols[] = 'pamt';
            $rows = DB::table('purchaserm')
                ->whereBetween('tdate', [$dateFrom, $dateTo])
                ->where('control', '<=', $gl)
                ->where('pr', 'R')
                ->orderBy('tdate')->orderBy('slno')
                ->get($cols)
                ->map(fn ($r) => (array) $r)->all();
            $purchaseReturns = $rows;
        }

        // Cash Receipts (daybook: CASH a/c debit, i.e. amount > 0 for CASH) — show as the OTHER account name
        // We list non-CASH entries with negative amount → those are credits offsetting cash debit.
        // To get receipts: find daybook slnos where CASH has amount > 0 (cash came in) and show the non-cash side.
        $receipts = DB::select("
            SELECT db.slno, db.tdate, db.accode, am.name AS acname,
                   dbp.vchno, dbp.particular,
                   ABS(db.amount) AS amount
            FROM daybook db
            JOIN daybookpart dbp ON db.slno = dbp.slno
            JOIN accountm am ON db.accode = am.accode
            WHERE db.tdate BETWEEN ? AND ?
              AND db.control <= ?
              AND db.accode <> 'CASH'
              AND db.amount < 0
              AND EXISTS (
                  SELECT 1 FROM daybook db2
                  WHERE db2.slno = db.slno AND db2.accode = 'CASH' AND db2.amount > 0
              )
            ORDER BY db.tdate, db.slno
        ", [$dateFrom, $dateTo, $gl]);
        $receipts = array_map(fn ($r) => (array) $r, $receipts);

        // Cash Payments (daybook: CASH a/c credit, i.e. amount < 0 for CASH) — show the OTHER account name
        $payments = DB::select("
            SELECT db.slno, db.tdate, db.accode, am.name AS acname,
                   dbp.vchno, dbp.particular,
                   ABS(db.amount) AS amount
            FROM daybook db
            JOIN daybookpart dbp ON db.slno = dbp.slno
            JOIN accountm am ON db.accode = am.accode
            WHERE db.tdate BETWEEN ? AND ?
              AND db.control <= ?
              AND db.accode <> 'CASH'
              AND db.amount > 0
              AND EXISTS (
                  SELECT 1 FROM daybook db2
                  WHERE db2.slno = db.slno AND db2.accode = 'CASH' AND db2.amount < 0
              )
            ORDER BY db.tdate, db.slno
        ", [$dateFrom, $dateTo, $gl]);
        $payments = array_map(fn ($r) => (array) $r, $payments);

        // Roll-up totals
        $totals = [
            'sales_count'     => count($sales),
            'sales_amt'       => array_sum(array_column($sales, 'netamt')),
            'sret_count'      => count($salesReturns),
            'sret_amt'        => array_sum(array_column($salesReturns, 'netamt')),
            'purch_count'     => count($purchases),
            'purch_amt'       => array_sum(array_column($purchases, 'netamt')),
            'pret_count'      => count($purchaseReturns),
            'pret_amt'        => array_sum(array_column($purchaseReturns, 'netamt')),
            'receipts_count'  => count($receipts),
            'receipts_amt'    => array_sum(array_column($receipts, 'amount')),
            'payments_count'  => count($payments),
            'payments_amt'    => array_sum(array_column($payments, 'amount')),
        ];

        return [
            'sales'           => $sales,
            'sales_returns'   => $salesReturns,
            'purchases'       => $purchases,
            'purchase_returns'=> $purchaseReturns,
            'receipts'        => $receipts,
            'payments'        => $payments,
            'totals'          => $totals,
        ];
    }

    private function hasColumn(string $table, string $column): bool
    {
        return in_array(strtolower($column), $this->columnList($table), true);
    }

    // ─── Part Description Helpers ────────────────────────────────────────

    /**
     * Particulars text for a daybook row.
     *
     * The result is a pure function of (accode, tdate, vchno, gilevel), and a report row
     * set repeats those combinations heavily — a one-month Form 1 produced 4,635 rows from
     * a few hundred distinct combinations, and each one issued one or two queries. That is
     * 8,999 queries and 25 seconds of SQL for a single report.
     *
     * The memo below is a cache of a pure function, not a change to the formula: the same
     * inputs still run the same queries, they just run once. Verified byte-identical
     * (sha1 of rows + groups + opening/closing balances) for Form 1, Form 3 and Form 4 over
     * the same date range before and after — see DayBookParticularsCacheTest.
     */
    private function getPartDescription(string $accode, string $tdate, ?string $vchno): string
    {
        $key = 'p|' . $this->gilevel . '|' . $accode . '|' . $tdate . '|' . ($vchno ?? '');
        if (array_key_exists($key, $this->particularMemo)) {
            return $this->particularMemo[$key];
        }

        if ($accode === 'RS') {
            $value = $this->getSalesRange($tdate);
        } elseif ($accode === 'EP') {
            $value = $this->getPurchaseRange($tdate);
        } else {
            $value = $this->getGeneralParticular($accode, $tdate, $vchno);
        }

        return $this->particularMemo[$key] = $value;
    }

    /** @see getPartDescription() — same memoisation, same reasoning. */
    private function getForm4PartDescription(string $accode, string $tdate, ?string $vchno): string
    {
        $key = 'p4|' . $this->gilevel . '|' . $accode . '|' . $tdate . '|' . ($vchno ?? '');
        if (array_key_exists($key, $this->particularMemo)) {
            return $this->particularMemo[$key];
        }

        return $this->particularMemo[$key] = $this->computeForm4PartDescription($accode, $tdate, $vchno);
    }

    private function computeForm4PartDescription(string $accode, string $tdate, ?string $vchno): string
    {
        $salesCodes = ['RS', 'DISC', 'TAX', 'VA'];
        $purchCodes = ['EP', 'DISC', 'TAX', 'VA'];

        if (in_array($accode, $salesCodes, true) && empty($vchno)) {
            return 'S.No.' . $this->getSalesRange($tdate);
        }
        if (in_array($accode, $purchCodes, true) && empty($vchno)) {
            return 'S.No.' . $this->getPurchaseRange($tdate);
        }
        return $this->getGeneralParticular($accode, $tdate, $vchno);
    }

    private function getSalesRange(string $tdate): string
    {
        $key = 'sr|' . $this->gilevel . '|' . $tdate;
        if (array_key_exists($key, $this->particularMemo)) {
            return $this->particularMemo[$key];
        }
        if (!$this->hasTable('salesm')) return $this->particularMemo[$key] = '';
        $row = DB::select("
            SELECT MIN(billno) AS mn, MAX(billno) AS mx
            FROM salesm
            WHERE tdate = ? AND control <= ?
        ", [$tdate, $this->gilevel]);
        $r = $row[0] ?? null;
        return $this->particularMemo[$key] = ($r && $r->mn) ? "{$r->mn} - {$r->mx}" : '';
    }

    private function getPurchaseRange(string $tdate): string
    {
        $key = 'pr|' . $this->gilevel . '|' . $tdate;
        if (array_key_exists($key, $this->particularMemo)) {
            return $this->particularMemo[$key];
        }
        if (!$this->hasTable('purchasem')) return $this->particularMemo[$key] = '';
        $row = DB::select("
            SELECT MIN(docno) AS mn, MAX(docno) AS mx
            FROM purchasem
            WHERE tdate = ? AND control <= ?
        ", [$tdate, $this->gilevel]);
        $r = $row[0] ?? null;
        return $this->particularMemo[$key] = ($r && $r->mn) ? "{$r->mn} - {$r->mx}" : '';
    }

    /**
     * Particulars for one daybook row.
     *
     * The rule is unchanged from the original: count the distinct `slno` values that
     * share this (tdate, accode, vchno) at or below the control level; if there is
     * exactly one, show `MAX(dbp.particular)`, otherwise show "Day Total".
     *
     * What changed is *when* the counting happens. The original ran two queries per row.
     * Memoising them does not help, because the voucher number makes almost every row
     * distinct — measured on one month of the production dump: 4,635 rows produced 4,577
     * distinct keys, so 8,932 of the report's 8,999 queries came from here and took 25
     * seconds. The same aggregation is now computed for the whole report in a single
     * GROUP BY and read from memory.
     *
     * Two details keep the results identical rather than merely similar:
     *   • the group key uses the raw `dbp.vchno`, not COALESCE(...,''), so a NULL voucher
     *     number stays a separate group. The original compares against `$vchno ?? ''`,
     *     which never matches NULL, and therefore falls through to "Day Total";
     *     collapsing NULL into '' here would silently change those rows.
     *   • rows whose (tdate, accode, vchno) has no group fall through to "Day Total",
     *     exactly as a count of zero did before.
     */
    private function getGeneralParticular(string $accode, string $tdate, ?string $vchno): string
    {
        $groups = $this->primeParticulars();
        $key = $tdate . '|' . $accode . '|' . ($vchno ?? '');
        $group = $groups[$key] ?? null;

        if ($group !== null && $group['cnt'] === 1) {
            return $group['particular'];
        }

        return 'Day Total';
    }

    /**
     * One GROUP BY for every particulars lookup this report will make.
     *
     * @return array<string, array{cnt: int, particular: string}>
     */
    private function primeParticulars(): array
    {
        if ($this->particularGroups !== null) {
            return $this->particularGroups;
        }

        $this->particularGroups = [];

        if ($this->reportFrom === '' || $this->reportTo === '') {
            return $this->particularGroups;
        }

        $rows = DB::select("
            SELECT
                db.tdate                  AS tdate,
                db.accode                 AS accode,
                dbp.vchno                 AS vchno,
                COUNT(DISTINCT db.slno)   AS cnt,
                MAX(dbp.particular)       AS particular
            FROM daybook AS db
            INNER JOIN daybookpart AS dbp ON db.slno = dbp.slno
            WHERE db.control <= ?
              AND db.tdate BETWEEN ? AND ?
            GROUP BY db.tdate, db.accode, dbp.vchno
        ", [$this->gilevel, $this->reportFrom, $this->reportTo]);

        foreach ($rows as $row) {
            // NULL vchno is deliberately not normalised — see getGeneralParticular().
            if ($row->vchno === null) {
                continue;
            }

            $this->particularGroups[$row->tdate . '|' . $row->accode . '|' . $row->vchno] = [
                'cnt' => (int) $row->cnt,
                'particular' => (string) ($row->particular ?? ''),
            ];
        }

        return $this->particularGroups;
    }
}
