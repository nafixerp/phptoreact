# 11 — Defects Found During Migration

Every item here was **found in the existing application** while migrating it, and
reproduced against the supplied production dump. None was introduced by this work.

The migration brief is explicit (§59, §108, §109) that unusual behaviour must be
investigated and reported rather than silently "fixed", because the running system is the
source of truth. So each entry states what was observed, how it was reproduced, whether it
was changed, and why.

| # | Severity | Area | Changed? |
|---|---|---|---|
| [D1](#d1) | **High** | Login accepts a password with no user code | No — made optional, off by default |
| [D2](#d2) | **High** | Passwords are reversibly encrypted, not hashed | No — documented, needs a data migration |
| [D3](#d3) | **High** | `userd` holds obsolete permission codes; all non-superusers are locked out | No — documented, with a translation plan |
| [D4](#d4) | **High** | Maintenance scripts were web-reachable at the document root | Yes — moved out of the served directory |
| [D5](#d5) | Medium | `CountryCurrencyController::getConfig()` can never read the database | No — behaviour preserved |
| [D6](#d6) | Medium | `reports/avg-rate-profit` fails under `ONLY_FULL_GROUP_BY` | No |
| [D7](#d7) | Medium | Day Book Form 4 output is order-dependent | No |
| [D8](#d8) | Medium | Account Ledger narration order depends on the query plan | No — an optimisation was reverted because of it |
| [D9](#d9) | Medium | `/api/dashboard/startup-summary` is called but never registered | Replaced with a real endpoint |
| [D10](#d10) | Medium | Migrations fail on a database without the legacy schema | Yes — guarded |
| [D11](#d11) | Medium | `expand_bill_prefix_lengths` fails under strict mode | Yes — made null-safe |
| [D12](#d12) | Medium | Test suite would drop the company database | Yes — guarded (after it happened once here) |
| [D13](#d13) | Low | Day Book and Account Ledger issued ~10,000 queries per report | Yes — batched, output proven identical |
| [D14](#d14) | Low | 50 menu items point at screens that were never implemented | No — rendered disabled |
| [D15](#d15) | Low | 14 production tables are referenced nowhere in the source | No — documented |
| [D16](#d16) | **Critical** | A private SSH key is committed to the repository | Removed from the tree — **the key must still be rotated** |
| [D17](#d17) | Medium | CI has never been able to install dependencies | Yes — fixed |

---

## D1 — Login accepts a password with no user code {#d1}

**Observed.** `NativeAuthController::login()` calls `UserM::authenticateLegacy($password)`,
which searches `userm` for *any* row whose `pcode` matches. No user code is asked for or
checked. Whoever's password matches is signed in as that user.

**Reproduced.** `POST /login` with only a password returns a session for the matching user.

**Impact.** Passwords are the only credential, and they are short (the recovered ones are
4–9 characters). Two users cannot share a password without one silently becoming the other.

**Disposition.** Not changed by default, because doing so would lock out every existing
user on the day of the switch. The API accepts an optional `code`; when supplied, the
password is verified against that user alone (`UserM::authenticateForCode`, already
present in the source). Setting `API_REQUIRE_USER_CODE=true` makes the code mandatory.
**Turning that on is the recommended first hardening step after the migration.**

## D2 — Passwords are reversibly encrypted, not hashed {#d2}

**Observed.** `UserM::fpCrypt()` shifts each character by `(index + 1) × (length + 2)`.
It is a positional substitution cipher, not a hash: the transformation is invertible.

**Reproduced.** Every password in the supplied dump was recovered in plaintext during this
audit by inverting the cipher. They are not reproduced here.

**Impact.** Anyone with read access to `userm` — a backup file, a support export, the 84 MB
SQL dump committed to this repository — has every user's password.

**Disposition.** Not changed. `pcode` is compared as raw bytes by
`authenticateLegacy()`/`verifyLegacyPasswordForCode()`, and existing rows cannot be
re-hashed without a coordinated password reset. The fix is a data migration: widen `pcode`,
store `bcrypt` on next successful login, and fall back to the legacy check only until every
user has signed in once. Planned in `10-DATA-MIGRATION-PLAN.md`.

## D3 — `userd` holds obsolete codes, so non-superusers are denied everything {#d3}

**Observed.** `CheckMenuAccess` compares against `MDI_*` codes. The supplied production
`userd` contains **109 rows across 4 users and not one `MDI_*` code** — the values are
PowerBuilder menu identifiers from the system this application replaced
(`m_tran_purch_edit`, `m_reprt_stkledger_itembased`, `m_mast_users_provideaccess`), mixed
with behavioural flags the Laravel code *does* read (`AFTERDATE`, `CREDIT`, `ADMINBUTTON`).

No user in the dump is `ADMIN`, `MGR` or `DEVELOPER`, so nobody gets the superuser bypass.

**Reproduced.** `SELECT COUNT(*) FROM userd WHERE TRIM(menuitem) LIKE 'MDI\_%'` → `0`.
Signing in as user `03` and requesting any guarded screen returns 403.

**Impact.** Every screen except the dashboard shell returns 403 for every user. The
behavioural flags still work, because controllers read those by name.

**Disposition.** Not changed — the migrated system behaves identically, by design. This is
an operational data task: grant `MDI_*` codes through Provide Access, or create an `ADMIN`
user. `10-DATA-MIGRATION-PLAN.md` carries a mapping from the obsolete `m_*` identifiers to
their `MDI_*` equivalents so existing grants can be translated rather than re-entered.

## D4 — Maintenance scripts were web-reachable {#d4}

**Observed.** `alter.php`, `install.php`, `install-app.php`, `bigdump.php`, `usm.php`,
`rearange.php`, `clear.php`, `show_dbs.php`, `mphp.php`, `sql_cleaner.html` and others sat
at the document root. They execute arbitrary SQL, list databases and rewrite tables. Several
have no authentication.

**Disposition.** **Changed.** Moved to `legacy-maintenance-scripts/`, outside
`backend/public`, so they are no longer served. Their functionality already exists inside
`AdministrationController` behind a permission. They are kept in the repository rather than
deleted so nothing is lost, and are excluded from any deployment (see the deployment guide).

## D5 — Country/currency configuration can never load {#d5}

**Observed.** `CountryCurrencyController::getConfig()` is `public static`, but its body calls
`$this->hasTable(...)`. In a static context `$this` is undefined, so PHP raises an `Error` —
which the surrounding `catch (\Throwable)` swallows, returning `defaultConfig()` every time.

**Reproduced.** Calling `CountryCurrencyController::getConfig()` returns the India default
regardless of what `country_currency_config` contains.

**Impact.** A deployment configured for another country silently runs on Indian defaults —
currency symbol, date format, tax label, weight unit.

**Disposition.** Not changed. The method is called during login, and the API calls the same
method, so both systems behave identically. Fixing it would change currency and tax labels
on a live system, which is a decision for the business rather than a migration side effect.
The one-line fix is to make the method non-static or use `self::` helpers.

## D6 — `reports/avg-rate-profit` fails under `ONLY_FULL_GROUP_BY` {#d6}

**Observed.** `SQLSTATE[42000] 1055: 'db.opaccode' isn't in GROUP BY`.

**Reproduced.** Calling `AvgRateProfitController::index()` **directly**, bypassing the API,
raises the same error — so this is not a migration artefact. `config/database.php` sets
`'strict' => true`, which enables `ONLY_FULL_GROUP_BY` on the connection.

**Impact.** The Average Profit report has never worked on a connection with strict mode on.

**Disposition.** Not changed. The query needs its `GROUP BY` corrected, which requires
knowing which grouping the report intends — exactly what §93 says not to guess at. It is the
only one of the 122 catalogued reports that fails; the other 121 run.

## D7 — Day Book Form 4 output is order-dependent {#d7}

**Observed.** Two consecutive runs of Form 4 over the same date range produce different
output. The row query orders only by date, so equal-date rows can come back in a different
order, and Form 4's balance brought-down/carried-forward is assigned by position.

**Reproduced.** Hashing the rendered rows across runs gives different digests for Form 4;
Form 1 and Form 3 are stable.

**Disposition.** Not changed. Making the order deterministic would alter which row carries
the balance line — a visible change to a report nobody asked to change.

## D8 — Account Ledger narration order depends on the query plan {#d8}

**Observed.** The opposite-leg query has no `ORDER BY`, and the narration string is built by
joining the legs in the order returned. Changing how the rows are fetched changes the text.

**Reproduced.** Replacing the unindexable `LEFT JOIN accountm ON TRIM(d.accode) =
TRIM(a.accode)` with an indexed lookup — worth about 10 seconds on a one-month CASH ledger —
produced different narration text on the EP ledger, with identical data.

**Disposition.** The optimisation was implemented, measured, found to change output, and
**reverted**. The join remains the report's dominant cost and is commented in place. Fixing
it properly means giving the legs an explicit order, which is a deliberate decision about a
report's output.

## D9 — The dashboard calls an endpoint that does not exist {#d9}

**Observed.** `resources/views/native/dashboard.blade.php` fetches
`/api/dashboard/startup-summary`. No such route is registered — `php artisan route:list`
has no match, and the request 404s.

**Disposition.** **Replaced.** `GET /api/v1/dashboard/summary` computes today's sales,
purchases, receipts, payments, cash in hand, customer outstanding and supplier payable from
the ledger and registers, using the conventions in `docs/accounting-posting-logic.md`. Its
receivable figure was cross-checked against `AcReceivablePayableSummaryController` and
reproduces it exactly (318 parties, 28,566,132.99).

## D10 — Migrations fail on a database without the legacy schema {#d10}

**Observed.** `2026_03_30_143836_add_discount_to_daybookpart` calls `Schema::table('daybookpart', …)`
with no `hasTable()` guard. On a fresh database — before the company dump is imported — the
migration fails and every later migration is blocked.

**Disposition.** **Changed.** Guarded with `hasTable()`, matching how the repository's other
legacy-table migrations are already written.

## D11 — `expand_bill_prefix_lengths` fails under strict mode {#d11}

**Observed.** The migration widens `salestype` columns to `NOT NULL DEFAULT ''`, but the
production rows hold `NULL`. Under `STRICT_TRANS_TABLES` MySQL raises
`Data truncated for column 'formno'` and the migration aborts.

**Disposition.** **Changed.** The migration now normalises `NULL` to `''` before the
`ALTER`. Without this it cannot run against real data at all.

## D12 — The test suite would drop the company database {#d12}

**Observed.** `ReorderLevelTest` uses `RefreshDatabase`, which runs `migrate:fresh` — a full
drop. The suite connects to whatever `.env` points at.

**Reproduced.** It happened during this migration: a suite run dropped all 125 legacy tables
from the working database, which had to be restored from the dump.

**Disposition.** **Changed**, twice over. `tests/TestCase.php` refuses `RefreshDatabase`,
`DatabaseMigrations` and `DatabaseTruncation` unless the database name looks disposable
(`*_test`, `test_*`, `*_testing`) or `TEST_DB_ALLOW` is set. `ReorderLevelTest` now runs on
throwaway SQLite. Read-only feature tests skip themselves when the legacy schema is absent.

## D13 — Reports issued roughly one query per row {#d13}

**Observed and measured** on the production dump:

| Report | Before | After | Output |
|---|---|---|---|
| Day Book, Form 1, one month | 8,999 queries · 26.4 s | 68 queries · 0.5 s | byte-identical |
| Day Book, Form 4, one month | 8,957 queries · 4.8 s | 68 queries · 0.3 s | byte-identical |
| Account Ledger, CASH, one month | 10,394 queries · 17.8 s | 25 queries | byte-identical |

**Disposition.** **Changed**, with the equivalence proven rather than assumed. Both fixes
batch a per-row lookup into one query for the page; neither alters a formula, a filter or an
ordering. `DayBookReportTest` and `AccountLedgerReportTest` re-derive the original per-row
rule from its own SQL and compare. Indexes were added on `daybook(tdate, accode)`,
`daybook(tdate, control)` and the `salesm`/`purchasem` date+control pairs; nothing was dropped.

## D14 — 50 menu items lead nowhere {#d14}

**Observed.** `menuSpec` in the legacy dashboard has 373 leaves; `moduleConfigMap` registers
a target for 323. The other 50 — `printer-setup`, the HR letter set, several "other reports"
— are placeholders.

**Disposition.** Not changed. They are carried into `backend/config/navigation.php` with
`path => null` and render disabled with a tooltip, so a module never silently disappears
(§111). Enumerated in `02-MODULE-INVENTORY.md`.

## D15 — 14 production tables are referenced nowhere {#d15}

**Observed.** `apidata`, `codehelp`, `comntable`, `daylock`, `followups`, `gensys`,
`messagetable`, `nationality`, `onerec`, `otptrack`, `phonebook`, `phoneptype`, `possys`,
`wstg` appear in no file under `app/`, `resources/`, `routes/` or `database/`.

Two are worth calling out:

- **`phonebook`** holds 3,406 rows, but `PhoneBookController` reads `clients` instead — the
  table is a leftover from the previous system.
- **`daylock`** holds 9,190 rows. Its name implies per-day posting locks, but nothing in the
  Laravel code reads it, so **back-dated posting is not actually prevented by it**.

**Disposition.** Not changed. Retained read-only and not exposed by the API. Evidence for
each is tabulated in `03-DATABASE-DICTIONARY.md`.


## D16 — A private SSH key is committed to the repository {#d16}

**Observed.** `.ssh_tmp/id_rsa` is a tracked file containing an **OpenSSH private key**.

**Reproduced.** `ssh-keygen -y -f .ssh_tmp/id_rsa` derives a valid public key, so this is a
usable private key, not a placeholder. `git log -- .ssh_tmp/id_rsa` shows it entering the
history in commit `b044020` ("initial changes") and it is present on the remote.

**Impact.** Anyone with read access to this repository — now, or at any point since that
commit — has the key. Wherever its public half is installed as an authorised key, they can
authenticate as its owner.

**Disposition.** The file has been **removed from the working tree and from tracking**, and
`.gitignore` now refuses `id_rsa*`, `*.pem`, `*.key` and the other usual shapes so another
cannot be added by accident.

**That is not sufficient, and this must not be treated as closed.** Deleting a file removes
it from future checkouts; it remains in every commit that contained it, in every clone, and
in the remote. Three things are still required, in this order:

1. **Rotate the key now.** Generate a new pair, install the new public key wherever the old
   one is authorised, and remove the old public key. Do this first — it is what actually
   ends the exposure, and it does not depend on anyone else.
2. **Audit where the old key was used.** Check `authorized_keys` on every server, and any
   deploy key or CI credential in the hosting provider. Look for authentications by that
   key since the commit date.
3. **Purge it from history**, with `git filter-repo` or BFG, then force-push and have every
   clone re-cloned. Only worth doing after step 1, and it is disruptive — coordinate it.

Also removed from tracking in the same change: about **40 MB** of intermediate PDF
rendering output (`.tmp_pdf_contact/`, `.tmp_pdf_images/`, `.tmp_pdf_render/`,
`.tmp_pdf_render_sheets/`, `.tmp_pdf_text/`) that had been committed at the document root.
Working artefacts, not source. Moved to `scratch-artifacts/` and ignored.


## D17 — CI has never been able to install dependencies {#d17}

**Observed.** The `Laravel` workflow could not complete `composer install`. Three separate
causes, each of which alone is fatal:

1. **The PHP version was wrong.** The workflow pinned `php-version: '8.0'`, but
   `composer.json` requires `"php": "^8.2"`. Composer refuses before installing anything.
   This predates the migration — the workflow could never have passed as written.
2. **The paths were wrong after the restructure.** Moving the Laravel application into
   `backend/` left the workflow looking for `.env.example`, `composer.json` and `artisan`
   at the repository root. **This one is mine**, introduced by the restructure.
3. **The lockfile pinned an unfetchable version.** `nette/utils` was locked at `v4.1.2`,
   whose upstream tag has since been recreated, so composer fails with
   `fatal: reference is not a tree`. Reproduced from a clean cache with `--prefer-dist`,
   so it is not a local artefact.

A fourth surfaced once the first three were fixed: **two migrations reached for a `mysql`
connection unconditionally**. `add_secondary_sync_indexes` and
`widen_legacy_sync_docno_columns` call `Schema::connection('mysql')` regardless of the
configured driver, so `php artisan migrate` threw on a fresh SQLite database — which is
what the test suite uses. Same class of defect as D10, and it means `artisan migrate` has
never worked on a non-MySQL connection.

**Disposition.** **Fixed**, and verified by reproducing the whole job locally from a clean
checkout and a clean composer cache before pushing:

- PHP bumped to 8.2, matching what `composer.json` actually requires.
- Both jobs given `working-directory: backend` / `frontend`.
- `nette/utils` bumped to `v4.1.5` — **the only package that moves**. Regenerating the
  whole lock would have carried 52 packages including a Symfony major, which does not
  belong in a migration PR.
- The two migrations now return early unless the default connection is MySQL. The tables
  they touch belong to the imported legacy schema and the statements use MySQL-specific
  syntax, so on any other driver there is nothing to do.
- A second job runs the front-end tests and build, which nothing was checking.

Result from the clean simulation: 36 migrations apply on bare SQLite, and
`php artisan test` reports **25 passed, 35 skipped** — the skips being the tests that need
a company database, which CI does not have.
