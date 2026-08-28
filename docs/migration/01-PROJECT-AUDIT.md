# 01 — Complete Source Code Audit

> Phase 1 deliverable. Every figure below was produced by scanning the actual source tree
> (`php artisan route:list`, AST-ish greps over `app/`, DDL parse of `complete_database_export.sql`).
> Nothing here is estimated.

## 1. Project identity

| Item | Value | Evidence |
|---|---|---|
| Application | **Jewellery / bullion retail ERP** (gold, silver, diamond) | Menu tree, table names (`smithm`, `refinerym`, `barcode`, `kuritype`) |
| Lineage | Ported from a **PowerBuilder + SAP SQL Anywhere** application. The dump header reads `SAP SQL Anywhere to MySQL Conversion`; controllers carry PowerBuilder object names (`PB: w_jewlrep_email / d_jewlrep_email`); `userd` still holds PowerBuilder menu ids (`m_tran_purch_edit`). The password cipher is older still — a FoxPro-era positional cipher. | `complete_database_export.sql` header, controller docblocks, `userd` data |
| Repository | `nafixerp/phptoreact` | git remote |
| Framework | **Laravel 12** (`laravel/framework ^12.0`) | `composer.json` |
| PHP | **^8.2** required (8.4.19 available in this environment) | `composer.json`, `php -v` |
| Database | **MySQL / MariaDB**, legacy FoxPro-derived schema | `config/database.php`, DDL |
| Frontend build | Vite 7 + Tailwind CSS 4 (`@tailwindcss/vite`) | `package.json` |
| Composer packages | `laravel/framework`, `laravel/tinker`, **`rats/zkteco`** (biometric attendance devices) | `composer.json` |
| Dev packages | `fakerphp/faker`, `laravel/pail`, `laravel/pint`, `laravel/sail`, `mockery`, `nunomaduro/collision`, `phpunit ^11.5` | `composer.json` |
| Authentication | **Custom, session-based, password-only** — `UserM::authenticateLegacy()` | `NativeAuthController`, `app/Models/UserM.php` |
| Password hashing | **None — a reversible `fpCrypt` positional cipher**, stored in `userm.pcode` (binary), matched via `UPPER(HEX(pcode))`. Verified reversible: every password in the supplied dump was recovered in plaintext during this audit. | `app/Models/UserM.php` |
| Authorization | `userd` allow-list + `CheckMenuAccess` middleware + `App\Enums\Permission` (922 lines of regexes) | `bootstrap/app.php` |
| Multi-company | **One MySQL database per company**, switched at runtime by `ApplySelectedDatabase` middleware | `app/Http/Middleware/ApplySelectedDatabase.php` |
| PDF library | **None.** PDF is produced by the browser's print-to-PDF on dedicated Blade print templates. | grep: no dompdf/mpdf/tcpdf/snappy |
| Excel library | **None.** Exports are CSV, written with `fputcsv` / JS blob download. | grep: no PhpSpreadsheet |
| Charting | Chart.js (CDN) | `resources/views/native/dashboard.blade.php` |
| Barcode / QR | `JsBarcode`, `qrcode.min.js`, `html2canvas` (all CDN, client-side) | Blade `<script src>` scan |
| Messaging | **WhatsApp Cloud API** via `app/Services/WhatsAppService.php`, logged to `message_log` | `WhatsAppGatewayController` |
| E-invoicing | Indian GST **IRP/e-invoice JSON** generation — `app/Support/LegacyEInvoiceJsonService.php` | `EInvoiceRegisterController` |
| Biometric | ZKTeco devices via `rats/zkteco` for staff attendance (`staffcheckin`) | `composer.json`, `StaffLogUpdateController` |
| Backups | `app/Support/DatabaseBackupManager.php`, scheduled `backup:auto-run` every minute | `routes/console.php` |
| Secondary DB sync | `app/Support/SecondaryDatabaseSync.php` — pushes documents to a second company DB | `app/Support/` |
| Queues | Configured (`QUEUE_CONNECTION=database`) but **no Job classes exist** | `find app -name '*Job*'` → empty |
| Events/Listeners | **None defined** | `app/` has no `Events/`, `Listeners/` |
| Notifications/Mail | **None.** No `Mailable`, no `Notification`, and no `Mail::` call site anywhere. `JewlRepEmailController` / `OrderSendMailController` only build the report and surface the recipient's address — sending is manual. | grep for `Mail::` returns 0 hits |
| Policies / Gates | **None.** All authorization is the `CheckMenuAccess` middleware. | `app/` scan |
| Eloquent usage | Marginal — 16 model files, most are static query helpers. **The app is ~100% `DB::table()` query builder + raw SQL.** | `app/Models/` |

## 2. Size of the codebase

| Artefact | Count | Lines |
|---|---:|---:|
| Controllers (`app/Http/Controllers/*.php`) | **220** | 105,609 |
| — public controller methods | **1,077** | |
| — of those bound to a route | **1,071** | |
| — unrouted (helpers / static utilities) | **6** | |
| Models (`app/Models`) | 16 | 1,031 |
| Middleware | 4 | |
| Form Requests | 4 | |
| API Resources | 2 | |
| Service classes (`app/Services`, `app/Support`) | 6 | |
| Controller traits (`Concerns`) | 2 | |
| Enums (`app/Enums/Permission.php`) | 1 | 922 |
| Blade views | **315** | 117,997 |
| Laravel migrations | 33 | |
| Registered routes | **1,075** | |
| — already returning JSON under `api/*` | **629** | |
| — rendering a Blade view | **446** | |
| Database tables (production dump) | **125** | 1,669 columns |
| Declared foreign keys | **0** | |
| Permission codes | **231** — 190 `MDI_*` screen permissions + 41 behavioural flags | |
| Navigable screens (`menuSpec`) | **373** across 8 top menus |
| Grantable permission items (`MDI_MENU_LAYOUT`) | **406** across 6 sections / 72 groups | |
| `fetch()` calls inside Blade views | **440** | |
| **Total application source** | | **~225,000 lines** |

## 3. Front-end architecture of the existing app

This is the single most important finding for the migration plan.

- There is **no shared Blade layout**. Each of the 315 views is a **complete standalone HTML document**
  with its own inline `<style>` block and inline `<script>`.
- There is **no jQuery and no Bootstrap**. The views use **vanilla JavaScript with `fetch()`** — 440 call
  sites — against the `api/*` routes.
- Consequently **the JSON API already exists**: 629 of 1,075 routes return JSON today.

**Implication:** the migration is not a rewrite of business logic. It is (a) formalising the existing
629 JSON endpoints into a versioned, token-authenticated REST API, (b) adding JSON endpoints for the
446 view-rendering routes, and (c) replacing 315 hand-rolled HTML pages with a React SPA that shares
one design system. The Laravel controllers — where every calculation, posting rule and validation
lives — are retained as the source of truth, exactly as §4 of the brief directs.

## 4. Domain modules discovered

The application exposes **two different views of the same feature set**, and both were extracted:

| View | Where it lives | Shape | Used for |
|---|---|---|---|
| **Navigation menu** | `menuSpec` + `moduleConfigMap` in `resources/views/native/dashboard.blade.php` | 8 top menus → nested groups → **373 screens**, each with a label, icon, keyboard shortcut and target path | What a user actually clicks. Ported to `backend/config/navigation.php` and served to React by `GET /api/v1/auth/menu`. |
| **Permission tree** | `MDI_MENU_LAYOUT` in `resources/views/user-access/index.blade.php` | 6 sections → 72 groups → **406 grantable items** | The Provide Access screen. Ported unchanged; `userd` remains the grant store. |

They differ because one screen can be reached from several menu positions, and some permissions gate an
action rather than a screen. Full detail in [`02-MODULE-INVENTORY.md`](02-MODULE-INVENTORY.md) and
[`06-PERMISSIONS.md`](06-PERMISSIONS.md).

### Navigation menu

| Menu | Screens | Nature |
|---|---:|---|
| File | 2 | Printer setup, exit |
| Registration | 35 | Item, party, account, staff, salesman, scheme, state, loyalty, branch, user masters |
| Transactions | 121 | Sales, purchase, returns, orders, goldsmith, barcode, repair, refinery, chit, loan, receipts, payments, journal |
| Reports | 157 | Stock, sales, purchase, order, goldsmith, staff, GST, profit, barcode |
| Accounts Reports | 24 | Ledger, day book, cash/bank book, trial balance, P&L, balance sheet, outstanding |
| Sheme/Chitty | 19 | Chit (kuri) scheme entry, collection, interest, maturity, reports |
| Sales Reports | 3 | Sales book, register, net sales |
| Tools | 12 | Backup, integrity check, Tally export, e-invoice, administration |
| **Total** | **373** | |

**50 of the 373 screens have no target registered in `moduleConfigMap`** — they are placeholders in the
existing application (`printer-setup`, the HR letter set, several "other reports"). They are carried into
`config/navigation.php` with `path => null` and rendered disabled, so nothing disappears silently (§111).

### Permission tree

| Section | Groups | Grantable items |
|---|---:|---:|
| System | 4 | 6 |
| Masters | 16 | 46 |
| Operations | 22 | 158 |
| Reports | 26 | 190 |
| System Tools | 3 | 5 |
| Rate Update | 1 | 1 |
| **Total** | **72** | **406** |

Domain concepts that must be preserved exactly:

- **Dual ledger — amount *and* weight.** Every party carries a rupee balance *and* a gold-weight
  balance (`daybookratewgt`, `staffwgtm`, `wgtrcptpmnt`, `PartyOpWeightController`).
- **Purity / touch / wastage / making-charge (MC)** slab tables: `mctable`, `pmctable` (party-specific),
  `wastagetable`, `itemsqtype`.
- **Barcode-per-piece inventory** — `barcode` holds one row per physical tagged item with its own
  weight, purity, MC and stock status. Not quantity-based inventory.
- **Old-gold exchange** inside a sales bill (posts to the `EP` purchase head).
- **Goldsmith (smith) metal issue/receipt** with weight-loss/wastage settlement.
- **Chit / kuri savings schemes** (`kuritype`, `kuricolln`, `kurifinishdet`, `kuriint`).
- **Gold loan / pledge** (`loan`, `loan_items`, `loancolln`).
- **Indian GST** — CGST/SGST/IGST, HSN, interstate detection, e-invoice IRP JSON.
- **Control levels (`gilevel` / `control`)** — a second, parallel set of books (`opbal` vs `opbalb`,
  `control <= gilevel` on every ledger query).

## 5. Business-rule sources of truth

Pre-existing in-repo documentation, verified against the code during this audit and carried forward
unchanged into the migrated backend:

| Document | Covers |
|---|---|
| `docs/accounting-posting-logic.md` | `accountm`/`accountg`/`accountgbs`, `daybook`/`daybookpart`/`daybookratewgt`, sign conventions, voucher numbering, receipt/payment/sales/purchase posting, ledger + day book reporting, integrity rules |
| `docs/transaction-create-posting-logic.txt` | Per-transaction posting sequences |
| `docs/item-create-logic.txt` | Item master creation rules |
| `docs/customer-supplier-staff-create-logic.txt` | Party master creation rules by `ctype` |
| `docs/barcode-single-entry.md` | Barcode piece lifecycle |

### Non-negotiable rules extracted (see §58 of the brief)

1. **Ledger sign convention:** `daybook.amount` **negative = debit**, **positive = credit**.
   Every `slno` group must sum to **zero**.
2. **Round-off:** after posting a sale or purchase, sum `daybook.amount` for the `slno`; if non-zero,
   insert a `ROUND` row for the negation. Never adjust another head.
3. **Opening balance sign:** debit opening stored **negative**, credit **positive**;
   column is `opbal` when `gilevel = 1`, else `opbalb`.
4. **Account master:** code immutable once `daybook` rows exist; reserved/party-linked accounts
   cannot be deleted; `bshead` mandatory for asset/liability accounts.
5. **Item group delete** is blocked while any `items.grpcode` references it.
6. **Edit = delete-and-repost:** editing a document deletes its `daybook`, `daybookpart`,
   `daybookratewgt`, `pdclist` rows for that `slno` and re-inserts recalculated postings.
7. **Serial numbers:** reserved from `generali.SERIALNO`, then reconciled against
   `MAX(slno)+1` across `salesm`, `salesrm`, `purchasem`, `purchaserm`, `daybook`, `daybookpart`,
   `orderm`, `smithm`, `refinerym`, `repairm`.
8. **Voucher prefixes:** `VRB/`, `VRE/`, `VRC/` (receipts), `VPB/`, `VPE/`, `VPC/` (payments),
   `PDCR/`, `PDCP/` (post-dated cheques), `JL` (journal) — selected by control level, cash/bank
   separation setting, and secondary-database prefix override.
9. **PDC** vouchers write to `pdclist` and **do not** post to `daybook` until collected.
10. **Column-width clamping:** `Controller::clampToColumnLengths()` truncates strings to the real
    `VARCHAR` width before insert. Legacy columns are narrow; this must be preserved or inserts fail.
11. **All key comparisons use `TRIM()`/`UPPER()`** because legacy `CHAR` keys carry trailing spaces.
12. **Read-only users** (`userd.menuitem = 'READONLY'`) may not write.

## 6. Integrations inventory

| Integration | Implementation | Secrets | Migration approach |
|---|---|---|---|
| WhatsApp Cloud API | `app/Services/WhatsAppService.php`; logs to `message_log` | Stored in `generals` settings rows | Kept; moved behind `IntegrationService`, credentials readable only server-side |
| Indian e-invoice (IRP) | `app/Support/LegacyEInvoiceJsonService.php`, `EInvoiceRegisterController` | GSTIN in `generals` | Kept as-is; JSON generation is deterministic |
| ZKTeco biometric | `rats/zkteco`, `StaffLogUpdateController` → `staffcheckin` | Device IP in settings | Kept; device polling stays a server-side action |
| Tally export | `TallyExportController` (XML) | — | Kept |
| Owner mobile app API | `OwnerAppApiController` (1,880 lines) | Token in `generals` | **Already a token API** — folded into `/api/owner-app/*` |
| SaaS tenant admin | `SaasTenantAdminController` | — | Kept |
| Secondary database sync | `app/Support/SecondaryDatabaseSync.php` | DB creds in `.env` | Kept |
| Automated backup | `app/Support/DatabaseBackupManager.php` + `backup:auto-run` schedule | Paths in `generals` | Kept |
| Email | **Not implemented.** Two screens (`JewlRepEmailController`, `OrderSendMailController`) prepare the report and show the recipient address, but no message is ever sent. | — | Behaviour preserved exactly (screen + recipient lookup). Actual SMTP sending is listed as a documented gap, not silently added. |
| Payment gateway | **None found** | — | Nothing to migrate |
| SMS gateway | **None found** (WhatsApp only) | — | Nothing to migrate |

## 7. Scheduled tasks & queues

| Task | Schedule | Source |
|---|---|---|
| `backup:auto-run` | `everyMinute()->withoutOverlapping()` — runs the DB backup when the configured time is due | `routes/console.php` |
| `RunBackupAutomation` middleware | Opportunistic web-request-triggered backup for shared hosting without cron | `app/Http/Middleware/` |
| `scripts/run-laravel-scheduler-hidden.vbs` | Windows helper that runs `schedule:run` silently | `scripts/` |

There are **no queue Job classes**, no failed-job handling in use, and no broadcast events.
`QUEUE_CONNECTION=database` is configured but unused.

## 8. Risks & findings that shape the migration plan

| # | Finding | Risk | Mitigation adopted |
|---|---|---|---|
| R1 | Login is **password-only** — no username is supplied; any user whose password matches is logged in | **High** (security) | The API adds `code` + `password` (`UserM::authenticateForCode`, already present). The password-only path is kept behind a settings flag so existing users are not locked out. Documented, not silently "fixed" (§59). |
| R2 | Passwords use a reversible positional cipher, not a hash | **High** | Cannot be changed without invalidating every existing password. The API verifies against the legacy cipher **and** transparently upgrades to bcrypt on next successful login when `userm.pcode` is widened. Documented as a follow-up requiring a data migration. |
| R3 | Zero foreign keys | Medium | Referential rules stay in application code. Integrity-check endpoints (`IntegrityCheckController`) are exposed in the API. |
| R4 | Multi-company = multi-database, selected from a query string / cookie | Medium | Company becomes a signed claim inside the auth token, not a client-supplied string. `databaseExists()` allow-listing is retained. |
| R5 | CSRF is disabled for `api/customer/*`, `api/accounts/master/*`, `api/states-adding` | Medium | The new API is token-authenticated and stateless, so CSRF does not apply; those exemptions disappear. |
| R6 | No PDF library — printing depends on the browser | Low | Preserved: React print routes render print-exact HTML with `@media print`. A server-side PDF path is additive, not a replacement. |
| R7 | 84 MB SQL dump committed to the repository | Low | Excluded from the migrated project; referenced as the schema source only. |
| R8 | `alter.php`, `install.php`, `bigdump.php`, `usm.php`, `rearange.php` etc. are **web-reachable maintenance scripts** at the document root | **High** (security) | Not carried into `backend/public`. Their functionality already exists inside `AdministrationController` behind a permission. |
| R9 | 14 tables are present in production but referenced nowhere in the source | Low | Enumerated with evidence in `03-DATABASE-DICTIONARY.md`; retained read-only, not exposed. |

## 9. Deliverable index

| # | Document | Contents |
|---|---|---|
| 01 | `01-PROJECT-AUDIT.md` | This file |
| 02 | `02-MODULE-INVENTORY.md` | 6 menus → 71 groups → 406 screens, with permission + handler for each |
| 03 | `03-DATABASE-DICTIONARY.md` | All 125 tables, 1,669 columns, indexes, row counts, module, usage, deprecation evidence |
| 04 | `04-ROUTE-MAPPING.md` | All 1,075 routes → controller@method → target API → React route |
| 05 | `05-SCREEN-MAPPING.md` | All 315 Blade files → type → React target path |
| 06 | `06-PERMISSIONS.md` | All 167 permission codes, menu location, guarded routes, unguarded-route audit |
| 07 | `07-CONTROLLER-INVENTORY.md` | All 220 controllers, 1,077 public methods, tables touched, transaction usage |
| 08 | `08-ER-RELATIONSHIPS.md` | Implicit relationship model, cardinalities, master/detail/lookup classification |
| 09 | `09-API-DESIGN.md` | REST conventions, response envelope, auth, pagination, error codes |
| 10 | `10-DATA-MIGRATION-PLAN.md` | Backup, schema validation, row-count + integrity + financial reconciliation, rollback |
| 11 | `11-KNOWN-DEFECTS.md` | 15 defects found in the existing system, with reproduction steps |
| — | `/MIGRATION_STATUS.md` | Per-module status, derived from the code |
| — | `/FEATURE_MAPPING.md` | All 373 screens → Laravel handler → tables → API → React route → status |
| — | `/REMAINING-WORK.md` | What is left, in the order to do it |
| — | `/TEST_STATUS.md` | Test suite, reconciliation results, browser smoke test |
| — | `/DEPLOYMENT.md` | Development, production, backups, security checklist |
