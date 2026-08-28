# Test Status

```
cd backend && vendor/bin/phpunit
```

**31 tests · 2,959 assertions · green** (1 skipped by design — see below).

---

## Backend

| Suite | Tests | What it holds down |
|---|---:|---|
| `Unit/ApiRouteGuardTest` | 7 | Backend authorization across **all 820** `/api/v1` routes |
| `Unit/PermissionMatchTest` | 6 | The legacy path → permission matcher (pre-existing) |
| `Feature/AccountLedgerReportTest` | 3 | Batched document lookup equals the original per-row lookups |
| `Feature/DayBookReportTest` | 3 | Batched particulars equal the original per-row rule; every voucher balances |
| `Feature/ReorderLevelTest` | 10 | Reorder-level module (pre-existing) |
| `Feature/ExampleTest` | 2 | The application boots; `/` redirects to `/login` |

### Authorization coverage — `ApiRouteGuardTest`

The suite that makes it impossible to add an unguarded endpoint by accident:

1. **Every route requires a token** except `auth/bootstrap` and `auth/login`.
2. **Every first-class route resolves to a permission**, or is on an explicit list with a
   stated reason (session bootstrap, the caller's own account, the report proxy).
3. **Every mirrored legacy route requires exactly what its web twin requires.** This one
   caught a real hole: the guard was stripping the whole `/api/v1/legacy` prefix before
   handing the path to the matcher, so all 625 mirrored endpoints resolved to *no*
   permission and were reachable by any authenticated user.
4. **Authentication always runs before the permission guard** — otherwise the guard would
   have no user to check.
5. **Declared permission codes exist** in `Permission::all()` — catches a typo that would
   silently grant access to everyone.
6. **Every catalogued report names a known permission** — the report proxy shares one route,
   so a report with no permission would be readable by anyone.
7. **Every catalogued report points at a controller method that exists.**

### Report correctness

Both report optimisations were made by proving equivalence, not by assuming it. Each test
re-derives the *original* rule from its own SQL and compares it against the current
implementation, so the two cannot drift.

`DayBookReportTest` additionally asserts a property of the data itself: **every voucher in
`daybook` sums to zero**. Against the supplied production database, all 8,351 do.

`AccountLedgerReportTest` covers the two cases that make the batched lookup subtle — an
account with no master row, and one whose name is `NULL`. Both must fall back to the account
*code*, not to a blank. Getting that wrong was caught during development by comparing
rendered output hashes.

### Skipped tests

One test skips when the database holds no `daybookpart` row with a `NULL` voucher number —
there is nothing to assert. Every database-backed test calls `markTestSkipped()` when the
legacy schema is absent, so the suite runs on a machine with no company database.

### Test-database safety

`tests/TestCase.php` refuses `RefreshDatabase`, `DatabaseMigrations` and
`DatabaseTruncation` unless the database name looks disposable (`*_test`, `test_*`,
`*_testing`) or `TEST_DB_ALLOW=true`.

This is not theoretical. During this migration a suite run with those traits active dropped
all 125 legacy tables from the working database, which had to be restored from the dump. The
guard exists because that happened.

---

## Verification beyond the unit suite

| Tool | Purpose |
|---|---|
| `php tools/reconcile.php --check` | Ten integrity checks plus the control totals |
| `php tools/reconcile.php --before` / `--after --baseline=…` | Proves nothing moved across a schema change |
| `node tools/browser-smoke.mjs` | Signs in and walks every migrated screen in Chromium |

### Reconciliation, run against the supplied production database

```
── Integrity ────────────────────────────────────────────────────
ok   Vouchers whose legs do not sum to zero         0
ok   Postings to an account that does not exist     0
ok   Ledger legs with no voucher header             0
ok   Sales lines with no bill                       0
ok   Sales-return lines with no document            0
ok   Purchase lines with no bill                    0
ok   Purchase-return lines with no document         0
ok   Order lines with no order                      0
ok   Goldsmith lines with no document               0
ok   Items in a group that does not exist           0

── Financial ────────────────────────────────────────────────────
     daybook.total_debit                            827,645,569.16
     daybook.total_credit                           827,645,569.16
     daybook.net (must be 0)                                  0.00
     daybook.vouchers                                          8351
     cash_in_hand                                      2,835,789.83
     receivable.total  (318 parties)                  28,566,132.99
     payable.total     (31 parties)                   14,347,007.52
     sales.documents / total                    2,059 / 73,069,087
     purchases.documents / total                1,415 / 215,539,987
```

Total debit equals total credit to the paisa, and every referential check passes. The
receivable figure was independently reproduced by `AcReceivablePayableSummaryController` —
same 318 parties, same ₹28,566,132.99.

The comparison mode was itself tested by inserting one row and confirming it is caught:

```
DIFF Row count      itemgrp                     12 -> 13
FAIL — 1 difference(s). Investigate before proceeding.
```

### Browser smoke test

Run in Chromium against the restored production database, signed in as a superuser:

```
dashboard: 14 cards
ok    /groups                    — "Item Group" 12 rows
ok    /item-master               — "Item Master" 25 rows
ok    /accounts/master/account   — "Chart of Accounts" 25 rows
ok    /customer?type=C           — "Customers" 25 rows
ok    /sales-bill                — "Sales Register" 25 rows
ok    /reports                   — "Reports" (122 report links)
ok    /purity-type               — "Purity Type" 4 rows
ok    /sales-man                 — "Salesman" 25 rows
```

Also verified by hand in the browser: session restore from a stored token, the
permission-filtered menu (a user with no `MDI_*` grants sees almost nothing, which is
correct — defect D3), read-only write blocking, and per-`ctype` party permissions
(`/customer?type=S` requires `MDI_SUPPLIER_MASTER`, not `MDI_CUSTOMER`).

---

## Front end

`vitest` and Testing Library are configured; **no specs are written yet.** The obvious
starting points are the pure functions:

- `src/utils/format.js` — money, weight and date formatting, and the rounding that must
  match what MySQL stores
- `src/services/permissions.js` — grant checks and the *negative* behavioural flags
  (`AFTERDATE` means "do **not** allow after-date entry", which is easy to invert)

This is listed in `REMAINING-WORK.md` §7.
