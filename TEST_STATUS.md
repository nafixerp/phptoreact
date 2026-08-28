# Test Status

```
cd backend  && vendor/bin/phpunit     # 60 tests · 3,031 assertions
cd frontend && npm test               # 46 tests
```

**106 tests · 3,077 assertions · green** (1 skipped by design — see below).

---

## Backend

| Suite | Tests | What it holds down |
|---|---:|---|
| `Unit/ApiRouteGuardTest` | 7 | Backend authorization across **all 820** `/api/v1` routes |
| `Unit/PermissionMatchTest` | 6 | The legacy path → permission matcher (pre-existing) |
| `Feature/MasterCrudTest` | 16 | Master CRUD through HTTP: duplicate and referential guards, read-only enforcement, per-`ctype` permissions, audit writes |
| `Feature/AccountingPostingTest` | 13 | The ledger invariants — balance, sign convention, orphans, voucher shape |
| `Feature/AccountLedgerReportTest` | 3 | Batched document lookup equals the original per-row lookups |
| `Feature/DayBookReportTest` | 3 | Batched particulars equal the original per-row rule; every voucher balances |
| `Feature/ReorderLevelTest` | 10 | Reorder-level module (pre-existing) |
| `Feature/ExampleTest` | 2 | The application boots; `/` redirects to `/login` |

### Accounting invariants — `AccountingPostingTest`

Asserted against the **existing data**, not against postings the test creates. These are
properties the ledger must hold whichever system wrote it, so a migration that broke a
posting rule would fail one of them:

- every voucher's legs sum to zero (8,351 vouchers, all pass)
- total debit equals total credit
- no posting names an account that is not in `accountm`
- no posting group lacks its `daybookpart` header
- receipt, payment and journal vouchers each have legs on **both** sides
- sales (`RS`) nets to a credit and purchases (`EP`) to a debit — an inverted sign
  convention anywhere would show up here
- round-off entries stay small; a large one means a real difference was absorbed rather
  than a remainder
- every sales bill **carrying an amount** has ledger postings

That last one found a real condition and then explained it: bill `2627-00641` has no
postings, but it also has no amount and no detail lines — a document number was allocated
and nothing was entered. The assertion was narrowed to bills with an amount, and a separate
test reports blank bills as a rate rather than failing on them.

### Master CRUD — `MasterCrudTest`

Exercised over HTTP against the real schema. The point is the guards, not the happy path:

- a duplicate code is refused with a field-level message
- a missing required field is refused with a field-level message
- a code is upper-cased on the way in, because the legacy joins compare `UPPER(TRIM(...))`
- deleting a group that still has items is refused with 409, and the group survives
- a read-only account may read and may not write, and nothing is written when it tries
- `/parties/S` requires `MDI_SUPPLIER_MASTER` — holding `MDI_CUSTOMER` is not enough
- an unknown sort key falls back to the default rather than reaching SQL
- `meta.total` is the full row count, not the page size
- a write lands in **both** audit destinations: `audit_log` with its values, and `delpart`
  in the wording the existing Update Log report expects

Fixture rows are prefixed `ZZT` and removed in `tearDown`; the test writes only rows it
created.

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

```
cd frontend && npm test
```

**46 tests, green.** They cover the pure functions where a silent bug would be most costly.

| Suite | Tests | What it holds down |
|---|---:|---|
| `utils/format.test.js` | 26 | Money, weight and date formatting; the Dr/Cr convention; rounding |
| `services/permissions.test.js` | 20 | Grant checks and the *negative* behavioural flags |

**These found a real bug.** `roundTo()` was implemented with `Number(x.toFixed(2))` and
documented as avoiding binary floating-point error. It does not: `(1.005).toFixed(2)` is
`"1.00"`, because 1.005 is stored as 1.00499999999999989 — the same trap as
`Math.round(x * 100) / 100`. It now shifts through exponential notation, which operates on
the decimal representation, and rounds half-away-from-zero to match PHP. Every case in the
test was checked against PHP's `round()` and agrees:

| | JS | PHP |
|---|---|---|
| `round(1.005, 2)` | 1.01 | 1.01 |
| `round(2.675, 2)` | 2.68 | 2.68 |
| `round(-2.5, 0)` | -3 | -3 |
| `round(-0.125, 2)` | -0.13 | -0.13 |

`Math.round` alone rounds -2.5 to **-2**, and in this schema a negative amount is a debit.

The date tests cover the trap §65 warns about: `displayDate` splits the ISO string rather
than constructing a `Date`, so a transaction date cannot shift across midnight through a
timezone conversion, and `toIsoDate` reads a typed `03/04/2026` as 3 April rather than
4 March.

Component and workflow tests are still to write — `REMAINING-WORK.md` §7.
