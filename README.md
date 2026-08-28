# Jewellery ERP — Laravel to React migration

A jewellery and bullion retail ERP being migrated from a server-rendered Laravel
application to a React single-page application over a REST API.

```
backend/                     Laravel 12 REST API  (the business logic, unchanged)
frontend/                    React 18 + Vite SPA
docs/migration/              The audit: what exists, what it does, what was found
tools/                       Analysis, reconciliation and smoke-test scripts
legacy-maintenance-scripts/  Quarantined. Never serve these.
```

**Start here:** [`MIGRATION_STATUS.md`](MIGRATION_STATUS.md) — what is done, on what
evidence, and what is not.

---

## What is being migrated

Measured from the source, not estimated:

| | |
|---|---:|
| Controllers | 220 (105,609 lines) |
| Blade views | 315 (117,997 lines) |
| Registered routes | 1,075 |
| Database tables | 125 (1,669 columns, **zero foreign keys**) |
| Screens | 373 |
| Reports | 122 catalogued |
| Permission codes | 231 |

The domain is gold, silver and diamond retail: per-piece barcoded inventory, purity and
wastage and making-charge slabs, old-gold exchange, goldsmith metal issue and settlement,
chit schemes, gold loans, Indian GST with e-invoicing, and a ledger that tracks **rupees
and metal weight in parallel**.

## The approach

The pre-migration application was already an API. Its 315 Blade views are vanilla-JavaScript
`fetch()` clients against 625 JSON endpoints, and those endpoints carry every posting rule,
tax calculation and report query the business depends on.

So this is not a rewrite of business logic. It is:

1. **Formalising the existing API.** The 625 endpoints are mounted at `/api/v1/legacy/...`
   behind bearer-token authentication and a permission guard that requires *exactly* what
   the web routes require — asserted by test, across all 820 routes.
2. **Adding first-class REST resources** for modules as they are migrated (195 so far).
3. **Replacing 315 hand-rolled HTML pages** with one React application.

Where a rule is complex — the 5,891-line sales bill controller, the item master's 50-field
payload map, party code reservation — the API **delegates to the original code** rather than
re-deriving it. There is one implementation of each business rule, and it is the one that
has been running in production.

## Quick start

```bash
cd backend
composer install && cp .env.example .env && php artisan key:generate
# point DB_DATABASE at a company database
php artisan migrate && php artisan serve

cd ../frontend
npm install && cp .env.example .env.local && npm run dev
```

Full instructions, including production, in [`DEPLOYMENT.md`](DEPLOYMENT.md).

> ### ⚠ Act on these before anything else
>
> **A private SSH key was committed to this repository** (`.ssh_tmp/id_rsa`). It has been
> removed from the working tree, but it remains in git history and on the remote, so
> **the key must be rotated** — deleting the file does not end the exposure. Defect D16.
>
> **The production permission table holds obsolete codes**, so every non-superuser is
> denied every screen — in the original system as much as in this one. Defect D3.
>
> Both, with fifteen other findings, are in
> [`docs/migration/11-KNOWN-DEFECTS.md`](docs/migration/11-KNOWN-DEFECTS.md).

## Documentation

| Document | What it holds |
|---|---|
| [`MIGRATION_STATUS.md`](MIGRATION_STATUS.md) | Per-module status, derived from the code |
| [`REMAINING-WORK.md`](REMAINING-WORK.md) | What is left, in the order to do it |
| [`TEST_STATUS.md`](TEST_STATUS.md) | Test suite, reconciliation results, browser smoke test |
| [`DEPLOYMENT.md`](DEPLOYMENT.md) | Development, production, backups, security checklist |
| [`docs/migration/01-PROJECT-AUDIT.md`](docs/migration/01-PROJECT-AUDIT.md) | Complete source audit |
| [`docs/migration/02-MODULE-INVENTORY.md`](docs/migration/02-MODULE-INVENTORY.md) | All 373 screens |
| [`docs/migration/03-DATABASE-DICTIONARY.md`](docs/migration/03-DATABASE-DICTIONARY.md) | All 125 tables, 1,669 columns |
| [`docs/migration/04-ROUTE-MAPPING.md`](docs/migration/04-ROUTE-MAPPING.md) | All 1,075 routes → API → React |
| [`docs/migration/05-SCREEN-MAPPING.md`](docs/migration/05-SCREEN-MAPPING.md) | All 315 Blade files → React target |
| [`docs/migration/06-PERMISSIONS.md`](docs/migration/06-PERMISSIONS.md) | All 231 permission codes |
| [`docs/migration/07-CONTROLLER-INVENTORY.md`](docs/migration/07-CONTROLLER-INVENTORY.md) | All 220 controllers, 1,077 methods |
| [`docs/migration/08-ER-RELATIONSHIPS.md`](docs/migration/08-ER-RELATIONSHIPS.md) | The relationship model, recovered from 624 joins |
| [`docs/migration/09-API-DESIGN.md`](docs/migration/09-API-DESIGN.md) | Envelope, auth, conventions |
| [`docs/migration/10-DATA-MIGRATION-PLAN.md`](docs/migration/10-DATA-MIGRATION-PLAN.md) | Backup, apply, verify, roll back |
| [`docs/migration/11-KNOWN-DEFECTS.md`](docs/migration/11-KNOWN-DEFECTS.md) | 17 defects found, with reproduction steps |

Pre-existing domain documentation — the source of truth for business rules — is in
[`docs/accounting-posting-logic.md`](docs/accounting-posting-logic.md),
`docs/transaction-create-posting-logic.txt`, `docs/item-create-logic.txt` and
`docs/customer-supplier-staff-create-logic.txt`.

Everything numbered in `docs/migration/` is regenerated from the source by the scripts in
[`tools/`](tools/README.md) — the counts cannot drift from the code.

## Rules this migration follows

Taken from the brief, and enforced in review:

- **The existing system is the source of truth.** Where behaviour looked wrong it was
  investigated, reproduced and *reported* — not silently corrected. Fifteen such findings
  are in `11-KNOWN-DEFECTS.md`, each with how to reproduce it and why it was or was not
  changed.
- **No business logic is re-derived.** Posting rules, numbering, stock movement and report
  queries stay in the code that has been running in production.
- **Backend authorization is the boundary.** Hiding a button in React is presentation;
  `ApiRouteGuardTest` proves every one of the 820 endpoints is independently guarded.
- **Optimisations must be proven, not assumed.** Two reports went from ~10,000 queries to
  ~25 with output hashed identical. A third optimisation was implemented, found to change a
  narration order, and reverted rather than shipped.

## Verification

```bash
cd backend && vendor/bin/phpunit           # 31 tests, 2,959 assertions
php ../tools/reconcile.php --check         # integrity + control totals
SMOKE_PASSWORD=... node ../tools/browser-smoke.mjs
```

Against the supplied production database: total debit equals total credit
(₹827,645,569.16), all 8,351 vouchers balance to zero, and all ten referential checks pass.
