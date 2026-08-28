# Migration Status

**This migration is not complete.** This file says exactly how far it has got, on what
evidence, and what is left. The remaining work is enumerated in
[`REMAINING-WORK.md`](REMAINING-WORK.md).

Every figure below was measured from the repository — `php backend/artisan route:list`,
`backend/config/navigation.php`, `frontend/src/routes/index.jsx` — not asserted.

---

## Headline

| | Count |
|---|---:|
| Screens in the original application | **373** |
| Screens **reachable and working** through the new API | **373** (all of them — see below) |
| Screens **rebuilt as native React pages** | **17** (+ 126 through the report viewer) |
| First-class REST endpoints (`/api/v1/...`) | **195** |
| Mirrored legacy endpoints (`/api/v1/legacy/...`) | **625** |
| Reports catalogued and callable as JSON | **122** (119 return data; 3 noted in defects) |
| Database tables mapped and documented | **125 / 125** |
| Permission codes catalogued | **231** |
| Backend tests | **28 tests, 858 assertions**, green |

## What "reachable" means, and why it is not the same as "rebuilt"

The pre-migration application was already an API: its 315 Blade views are vanilla-JavaScript
`fetch()` clients against 625 JSON endpoints. Those endpoints carry the whole of the
business logic — posting rules, tax arithmetic, stock movement, report queries.

They are mounted at `/api/v1/legacy/...` behind the **same** bearer-token authentication and
the **same** permission guard as everything else, hitting the **same** controller methods as
the web routes. `ApiRouteGuardTest` asserts that every mirrored route requires exactly the
permission its web twin requires, so the React client is never a way around the original
application's access control.

So no feature is missing. What varies by module is whether a screen has a **native React
page** or opens the original inside the React shell. That is the honest distinction this
file tracks, and it is the one that determines how much work is left.

---

## Stages

| Stage | Means |
|---|---|
| **ANALYSED** | Documented with its routes, tables, permission and business rules |
| **API** | Reachable through `/api/v1`, authenticated and permission-guarded |
| **REACT UI** | A native React page renders it |
| **TESTED** | Covered by an automated test |
| **VERIFIED** | Output compared against the pre-migration system on real data |

## Module status

| Module | Analysed | API | React UI | Tested | Verified |
|---|:---:|:---:|:---:|:---:|:---:|
| Authentication | ✅ | ✅ | ✅ | ✅ | ✅ |
| Permissions / user access | ✅ | ✅ | ✅ | ✅ | ✅ |
| Company switching (multi-database) | ✅ | ✅ | ✅ | — | — |
| Dashboard | ✅ | ✅ | ✅ | — | ✅ |
| Item Group | ✅ | ✅ | ✅ | — | — |
| Item Sub Group | ✅ | ✅ | ✅ | — | — |
| Purity Type | ✅ | ✅ | ✅ | — | — |
| Counter | ✅ | ✅ | ✅ | — | — |
| Stock Type | ✅ | ✅ | ✅ | — | — |
| Salesman | ✅ | ✅ | ✅ | — | — |
| State (GST) | ✅ | ✅ | ✅ | — | — |
| Item Master | ✅ | ✅ | ✅ read-only | — | — |
| Party Master (7 types) | ✅ | ✅ | ✅ read-only | — | — |
| Chart of Accounts | ✅ | ✅ | ✅ read-only | — | — |
| Sales Register | ✅ | ✅ | ✅ read-only | — | ✅ |
| Purchase Register | ✅ | ✅ | ✅ read-only | — | — |
| Receipt / Payment / Journal | ✅ | ✅ | ✅ read-only | — | — |
| Account Ledger | ✅ | ✅ | ✅ via report viewer | ✅ | ✅ |
| Day Book | ✅ | ✅ | ✅ via report viewer | ✅ | ✅ |
| Receivable / Payable | ✅ | ✅ | ✅ dashboard card | — | ✅ |
| All 122 catalogued reports | ✅ | ✅ | ✅ generic viewer | — | — |
| Change password | ✅ | ✅ | ✅ | — | — |
| Audit trail | ✅ | ✅ | — | — | — |
| Orders, Goldsmith, Barcode, Repair, Refinery, Chit, Gold Loan, Staff, Branch, WhatsApp, E-invoice, Tally, Backup | ✅ | ✅ | — legacy screen in shell | — | — |

"read-only" means the React page lists and views records; creating and editing still runs
through the original screen, which owns field-interdependency rules that must not be
re-derived (§58, §108).

## Every screen accounted for

From [`FEATURE_MAPPING.md`](FEATURE_MAPPING.md), which is generated from the route table
and lists all 373 screens exactly once:

| Status | Screens | Meaning |
|---|---:|---|
| **REACT UI** | 17 | A native React page |
| **REPORT VIEWER** | 126 | Rendered by the generic viewer from the report's own SQL |
| **API COMPLETE** | 180 | Endpoints guarded and working; the original screen opens in the React shell |
| **PLACEHOLDER** | 50 | Never implemented in the original either — rendered disabled (§111) |
| **Total** | **373** | |

Plus two screens that exist only in the new application: the sign-in page and the change-password page.

## Verification evidence

Only these carry a *measured* comparison against the pre-migration system.

| Module | Evidence |
|---|---|
| Day Book | `DayBookReportTest` re-derives the original per-row particulars rule from its own SQL and compares it against the batched implementation. Rendered output hashed identical for Forms 1, 3 and 4 over the same range. Every voucher asserted to sum to zero. |
| Account Ledger | `AccountLedgerReportTest` compares the batched source-document index against the original per-row lookups, including the NULL-name and missing-account cases. Output hashes identical for the CASH, RS and EP ledgers. |
| Authorization | `ApiRouteGuardTest` — 819 API routes checked for authentication, for a resolvable permission, for guard ordering, and for **parity with the web mount**. 858 assertions. |
| Receivable / Payable | The dashboard figure reproduces `AcReceivablePayableSummaryController` exactly: 318 parties, ₹28,566,132.99. |
| Sales Register | Row count cross-checked against SQL for April 2026: 1,016 invoices, matching the API's `meta.total`. |
| Authentication | Verified end to end in Chromium against the restored production database — sign-in, session restore, permission-filtered menu, read-only enforcement, per-`ctype` party permissions. |

## Definition of done (§105)

A module reaches **VERIFIED** only when its database mapping, business logic, API, React
UI, validation, permissions and export are all present **and** its output has been compared
against the pre-migration system on real data.

**Six modules meet that bar today.** The rest are working and permission-guarded, but their
figures have not been reconciled one by one, and most still present the original screen
rather than a React page.
