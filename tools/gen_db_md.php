<?php
$tables = json_decode(file_get_contents('docs/migration/_tables.json'), true);
$usage  = json_decode(file_get_contents('docs/migration/_table_usage.json'), true);

$purpose = [
  'accountg'=>['Accounts','Account groups (chart-of-accounts group master).'],
  'accountm'=>['Accounts','Account master — ledger heads. Master table.'],
  'accountgbs'=>['Accounts','Account-group → Balance-Sheet / P&L classification map.'],
  'advafter'=>['Orders','Order advances received after order booking.'],
  'alloys'=>['Masters','Alloy composition lookup used in purity/refinery maths.'],
  'apidata'=>['System','Generic API payload staging table.'],
  'appoint'=>['CRM','Customer appointments.'],
  'area'=>['Masters','Area / locality lookup for customer addressing.'],
  'barcode'=>['Inventory','Barcode master — one row per tagged piece (weight, purity, rates, stock status).'],
  'barcode_dmddet'=>['Inventory','Diamond/stone detail rows attached to a barcode piece.'],
  'barcodedmd'=>['Inventory','Barcode diamond summary.'],
  'barcodedoc'=>['Inventory','Barcode document/lot header.'],
  'clients'=>['Masters','Party master — customers, suppliers, goldsmiths, refiners, jewellery parties, depositors, staff (discriminated by `ctype`).'],
  'clients_advanced'=>['Masters','Extended party attributes (KYC, limits, extra contacts).'],
  'clients_kuridet'=>['Chit/Kuri','Per-customer chit (kuri) scheme enrolment details.'],
  'clientsgrp'=>['Masters','Party group master.'],
  'clientsgs'=>['Masters','Party gold-scheme linkage.'],
  'clientspict'=>['Masters','Party photo/image storage.'],
  'codehelp'=>['System','Legacy code-help lookup used by the original desktop UI.'],
  'collection'=>['Chit/Kuri','Chit collection entries.'],
  'comntable'=>['Masters','Commission slab table.'],
  'copartylimit'=>['Accounts','Party credit-limit configuration.'],
  'counter'=>['Masters','Sales counter master.'],
  'cpoints'=>['CRM','Customer loyalty point ledger.'],
  'daybook'=>['Accounts','Day book header — the central financial journal. Every posting writes here.'],
  'daybookpart'=>['Accounts','Day book detail (double-entry legs: account, debit/credit, weight, discount).'],
  'daybookratewgt'=>['Accounts','Rate/weight annotations for day book rows (metal-value accounting).'],
  'daylock'=>['System','Per-day lock flags preventing back-dated posting.'],
  'delpart'=>['Audit','Deletion / modification audit log (module, doc no, user, timestamp).'],
  'denom_master'=>['Accounts','Currency denomination master.'],
  'denom_trans'=>['Accounts','Denomination-wise cash count entries.'],
  'fashion'=>['Masters','Fashion/design lookup.'],
  'followups'=>['CRM','Customer follow-up notes.'],
  'generald'=>['System','General settings detail rows.'],
  'generali'=>['System','General settings — integer/numeric values.'],
  'generals'=>['System','General settings — string values. Primary application configuration store (shop name, GSTIN, print flags, rounding rules).'],
  'gensys'=>['System','Legacy system-generated settings.'],
  'gifttable'=>['CRM','Gift scheme slab table.'],
  'incharge'=>['Masters','Counter in-charge / supervisor master.'],
  'itemadj'=>['Inventory','Stock adjustment entries.'],
  'itemadjverify'=>['Inventory','Stock adjustment verification rows.'],
  'itemgrp'=>['Masters','Item group master.'],
  'items'=>['Masters','Item master — code, group, purity, HSN, wastage, MC, tax.'],
  'itemsothers'=>['Masters','Other (non-metal) item master.'],
  'itemsqtype'=>['Masters','Item quality/purity type master.'],
  'itemsstk'=>['Inventory','Item stock balances (qty + weight per item/purity/counter).'],
  'itemstmp'=>['Masters','Temporary/staging item rows before promotion to `items`.'],
  'itemsubgrp'=>['Masters','Item sub-group master.'],
  'kuricolln'=>['Chit/Kuri','Chit scheme collection ledger.'],
  'kurifinishdet'=>['Chit/Kuri','Chit maturity/finish detail.'],
  'kuriint'=>['Chit/Kuri','Chit interest posting.'],
  'kuritype'=>['Chit/Kuri','Chit scheme type master.'],
  'loan'=>['Gold Loan','Gold loan header.'],
  'loan_dates'=>['Gold Loan','Gold loan interest/date schedule.'],
  'loan_items'=>['Gold Loan','Pledged item detail per loan.'],
  'loancolln'=>['Gold Loan','Loan repayment collection.'],
  'mctable'=>['Masters','Making-charge slab table (item/purity/weight-range → MC).'],
  'messagetable'=>['Integrations','Legacy SMS/message template table.'],
  'modelm'=>['Masters','Model master header.'],
  'models'=>['Masters','Item model master.'],
  'nationality'=>['Masters','Nationality lookup.'],
  'oglist'=>['Orders','Order goldsmith issue list.'],
  'oitemtrand'=>['Other Items','Other-item transaction detail.'],
  'oitemtranm'=>['Other Items','Other-item transaction header.'],
  'onerec'=>['System','Single-row legacy control record.'],
  'orderd'=>['Orders','Order detail lines.'],
  'orderdga'=>['Orders','Order detail — gold/advance allocation.'],
  'orderdmodel'=>['Orders','Order detail model references.'],
  'orderm'=>['Orders','Order header (booking, advance, delivery date, status).'],
  'otptrack'=>['System','OTP issue/verification tracking.'],
  'pcard'=>['CRM','Point card issue register.'],
  'pcardtable'=>['CRM','Point card slab table.'],
  'pdclist'=>['Accounts','Post-dated cheque register.'],
  'phonebook'=>['CRM','Legacy standalone phone book (superseded by `clients`).'],
  'phoneptype'=>['CRM','Legacy phone-book party type lookup.'],
  'pmctable'=>['Masters','Party-specific making-charge table.'],
  'possys'=>['System','Legacy POS system flags.'],
  'purchased'=>['Purchase','Purchase invoice detail lines.'],
  'purchased_dmddet'=>['Purchase','Purchase diamond/stone detail.'],
  'purchasem'=>['Purchase','Purchase invoice header.'],
  'purchaserd'=>['Purchase','Purchase return detail lines.'],
  'purchaserm'=>['Purchase','Purchase return header.'],
  'ratehistory'=>['Masters','Daily metal rate history (gold/silver/platinum, multiple purities).'],
  'ratesetup'=>['Masters','Rate configuration defaults.'],
  'refineryd'=>['Refinery','Refinery bill detail.'],
  'refinerym'=>['Refinery','Refinery bill header.'],
  'repaird'=>['Repair','Repair job detail.'],
  'repairm'=>['Repair','Repair job header.'],
  'repcompl'=>['Repair','Repair complaint register.'],
  'rotable'=>['Masters','Reorder-level table.'],
  'route'=>['Masters','Delivery route master.'],
  'ruffwrk'=>['Goldsmith','Rough-work (ruff work) issue/receipt register.'],
  'salesd'=>['Sales','Sales invoice detail lines (item, weight, rate, MC, wastage, tax).'],
  'salesm'=>['Sales','Sales invoice header (party, totals, GST, round-off, payment split).'],
  'salesrd'=>['Sales','Sales return detail lines.'],
  'salesrm'=>['Sales','Sales return header.'],
  'salestype'=>['Masters','Sales type master.'],
  'saletype'=>['Masters','Legacy sale type lookup.'],
  'sman'=>['Masters','Salesman master.'],
  'smithd'=>['Goldsmith','Goldsmith transaction detail.'],
  'smithm'=>['Goldsmith','Goldsmith transaction header (issue/receipt of metal to smiths).'],
  'smithnewwrk'=>['Goldsmith','Goldsmith new work note.'],
  'smithsusp'=>['Goldsmith','Goldsmith suspense entries.'],
  'spdmddet'=>['Sales','Sales diamond/stone detail.'],
  'staff_log'=>['HR','Staff activity log.'],
  'staffcheckin'=>['HR','Biometric / manual attendance check-in records.'],
  'staffleave'=>['HR','Staff leave entries.'],
  'staffwgtd'=>['HR','Staff weight transaction detail.'],
  'staffwgtm'=>['HR','Staff weight transaction header.'],
  'state'=>['Masters','State master (GST state codes).'],
  'stkandprofit'=>['Reports','Stock-and-profit snapshot table.'],
  'stktype'=>['Masters','Stock type master.'],
  'suspac'=>['Accounts','Suspense account master.'],
  'suspentry'=>['Accounts','Suspense entries.'],
  'testdet'=>['Purity','Purity testing detail.'],
  'userd'=>['Security','Per-user granted menu permissions (`code` + `menuitem`).'],
  'userhist'=>['Security','User login/logout history (date, time, IP, user agent).'],
  'userm'=>['Security','User master (`code`, `name`, `pcode` = legacy FoxPro-encrypted password).'],
  'wastage'=>['Masters','Legacy wastage lookup.'],
  'wastagetable'=>['Masters','Wastage slab table.'],
  'wgtrcptpmnt'=>['Accounts','Weight receipt / payment entries.'],
  'wsaled'=>['Sales','Legacy wholesale detail.'],
  'wsalem'=>['Sales','Legacy wholesale header.'],
  'wsrefinery'=>['Refinery','Legacy refinery worksheet.'],
  'wstg'=>['Masters','Legacy wastage table.'],
  'wstgtable'=>['Masters','Wastage table.'],
];

$deprecated = ['apidata','codehelp','comntable','daylock','followups','gensys','messagetable','nationality','onerec','otptrack','phonebook','phoneptype','possys','wstg'];

// count rows in dump
$rowCounts = [];
$fh = fopen('complete_database_export.sql','r');
while (($line = fgets($fh)) !== false) {
    if (preg_match('/^INSERT INTO `([^`]+)`/', $line, $m)) {
        $t = strtolower($m[1]);
        $rowCounts[$t] = ($rowCounts[$t] ?? 0) + substr_count($line, '),(') + 1;
    }
}
fclose($fh);

$out  = "# Database Dictionary\n\n";
$out .= "Source of truth: `complete_database_export.sql` (production dump) — **".count($tables)." tables**, ";
$tc=0; foreach($tables as $t) $tc += count($t['cols']);
$out .= "**$tc columns**.\n\n";
$out .= "> **Critical finding:** the schema declares **zero foreign-key constraints**. All relationships are\n";
$out .= "> implicit and enforced in application code. The migrated backend must therefore keep the same\n";
$out .= "> referential logic in PHP/SQL — adding FKs to the live schema would reject existing rows.\n\n";
$out .= "> **Critical finding:** most legacy key columns are `VARCHAR` with trailing spaces (FoxPro heritage).\n";
$out .= "> Every join/compare in the existing code uses `TRIM()`/`UPPER()`. The migration keeps that pattern.\n\n";

$out .= "## Table index\n\n";
$out .= "| # | Table | Module | Rows in dump | Cols | PK | Used by (app/) | Status |\n|---|---|---|---|---|---|---|---|\n";
$i=0; ksort($tables);
foreach ($tables as $key => $t) {
    $i++;
    $p = $purpose[$key] ?? ['Unclassified',''];
    $used = count($usage[$key] ?? []);
    $status = in_array($key,$deprecated,true) ? '**DEPRECATED — unused**' : ($used ? 'MAPPED' : 'REVIEW');
    $out .= "| $i | `{$t['name']}` | {$p[0]} | ".number_format($rowCounts[$key] ?? 0)." | ".count($t['cols'])." | ".($t['pk'] ? '`'.implode(', ',$t['pk']).'`' : '_none_')." | $used file(s) | $status |\n";
}
$out .= "\n";

$out .= "## Deprecated / unused tables\n\n";
$out .= "These tables exist in the production schema but are **never referenced** by any file under `app/`,\n";
$out .= "`resources/`, `routes/` or `database/`. Evidence: full-text scan of the source tree for the table name.\n\n";
$out .= "| Table | Rows in dump | Evidence | Disposition |\n|---|---|---|---|\n";
foreach ($deprecated as $d) {
    $rc = $rowCounts[$d] ?? 0;
    $ev = 'No source reference';
    $disp = $rc > 0 ? 'Retain read-only (historical data); not exposed by the new API.' : 'Retain empty; not exposed by the new API.';
    if ($d === 'phonebook') { $ev = 'No source reference; `PhoneBookController` reads `clients` instead'; }
    if ($d === 'messagetable') { $ev = 'No source reference; superseded by `message_log` (WhatsAppService)'; }
    if ($d === 'daylock') { $ev = 'No source reference; day-locking is not enforced by the Laravel code'; }
    $out .= "| `$d` | ".number_format($rc)." | $ev | $disp |\n";
}
$out .= "\nNo table is silently ignored: every one of the ".count($tables)." tables appears in the index above.\n\n";

$out .= "## Full column definitions\n\n";
foreach ($tables as $key => $t) {
    $p = $purpose[$key] ?? ['Unclassified','—'];
    $out .= "### `{$t['name']}`\n\n";
    $out .= "**Module:** {$p[0]}  \n**Purpose:** ".($p[1] ?: '_Not yet classified._')."  \n";
    $out .= "**Rows in dump:** ".number_format($rowCounts[$key] ?? 0)."  \n";
    $out .= "**Referenced by:** ".($usage[$key] ? '`'.implode('`, `', array_slice($usage[$key],0,12)).'`'.(count($usage[$key])>12?' … +'.(count($usage[$key])-12).' more':'') : '_none_')."\n\n";
    $out .= "| Column | Type | Null | Default | Extra |\n|---|---|---|---|---|\n";
    foreach ($t['cols'] as $c) {
        $out .= "| `{$c['name']}` | `{$c['type']}` | ".($c['null']?'YES':'NO')." | ".($c['default']!==null?'`'.$c['default'].'`':'—')." | ".($c['extra'] ?: '—')." |\n";
    }
    if ($t['pk']) $out .= "\n**Primary key:** `".implode('`, `', $t['pk'])."`\n";
    if ($t['uniq']) { $out .= "\n**Unique keys:**\n"; foreach ($t['uniq'] as $n=>$cs) $out .= "- `$n` (`".implode('`, `',$cs)."`)\n"; }
    if ($t['keys']) { $out .= "\n**Indexes:**\n"; foreach ($t['keys'] as $n=>$cs) $out .= "- `$n` (`".implode('`, `',$cs)."`)\n"; }
    $out .= "\n";
}
file_put_contents('docs/migration/03-DATABASE-DICTIONARY.md', $out);
echo "wrote 03-DATABASE-DICTIONARY.md (".number_format(strlen($out))." bytes)\n";
file_put_contents('docs/migration/_rowcounts.json', json_encode($rowCounts));
