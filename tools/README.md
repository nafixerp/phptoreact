# Tools

Scripts that regenerate the migration documents and verify a database. Run them from the
**repository root**.

Everything numbered in `docs/migration/` is generated, so the counts in the documentation
cannot drift from the code.

## Verification

### `reconcile.php` — data integrity and control totals

```bash
cd backend
php ../tools/reconcile.php --check                          # integrity only
php ../tools/reconcile.php --before --out=before.json       # snapshot
# … apply a change …
php ../tools/reconcile.php --after --baseline=before.json   # compare
```

Ten integrity checks (every voucher sums to zero, no posting to a missing account, no
orphaned detail row, …) plus a fingerprint of row counts, trial balance, cash, receivable,
payable, monthly control totals and stock. Exits non-zero on any difference.

Options: `--database=NAME`, `--out=FILE`, `--baseline=FILE`, `--tolerance=0.01`.

### `browser-smoke.mjs` — every screen renders

```bash
npm install playwright
SMOKE_PASSWORD=... node tools/browser-smoke.mjs
```

Signs in and walks the migrated screens in a real browser, failing on a console error, a
5xx or a 404. Screenshots go to `$SMOKE_SHOTS` (default `/tmp/erp-smoke`).

Environment: `SMOKE_BASE_URL`, `SMOKE_USER`, `SMOKE_PASSWORD`, `SMOKE_SHOTS`,
`PLAYWRIGHT_CHROMIUM`.

## Regenerating the documentation

In order — later steps depend on earlier ones.

```bash
# 0. Prerequisites
cd backend && composer install && cd ..
mkdir -p docs/migration
php backend/artisan route:list --json > docs/migration/_routes.json

# 1. Schema
awk '/^CREATE TABLE/,/^\) ENGINE/' complete_database_export.sql > docs/migration/_schema_ddl.sql
php tools/analyze_db.php docs/migration/_schema_ddl.sql docs/migration/_tables.json
php tools/scan_usage2.php                 # which controllers touch which tables

# 2. Permissions and the menu
sed -n '290,837p' backend/resources/views/user-access/index.blade.php > docs/migration/_menu_raw.js
node tools/parse_menu.mjs docs/migration/_menu_raw.js docs/migration/_menu.json
php tools/map_perms.php                   # route -> permission, via the legacy matcher

# 3. Navigation tree consumed by the API and the React sidebar
sed -n '1477,1959p' backend/resources/views/native/dashboard.blade.php > /tmp/modmap.js
sed -n '2008,2528p' backend/resources/views/native/dashboard.blade.php > /tmp/menuspec.js
node tools/extract_nav.mjs /tmp           # -> docs/migration/_modules.json
php tools/gen_nav.php                     # -> backend/config/navigation.php
php tools/gen_reports_config.php          # -> backend/config/reports.php

# 4. Documents
php tools/gen_db_md.php                   # 03-DATABASE-DICTIONARY.md
php tools/gen_modules.php                 # 02-MODULE-INVENTORY.md
php tools/gen_routes_md.php               # 04-ROUTE-MAPPING.md
php tools/gen_screens.php                 # 05-SCREEN-MAPPING.md
php tools/gen_permissions.php             # 06-PERMISSIONS.md
php tools/gen_ctrl.php                    # 07-CONTROLLER-INVENTORY.md
php tools/gen_er.php                      # join evidence for 08-ER-RELATIONSHIPS.md
php tools/gen_feature_mapping.php         # FEATURE_MAPPING.md
```

## One-time transforms

`extract_legacy_api_routes.php` lifted the 625 `/api/...` route definitions out of
`routes/web.php` into `routes/legacy-api.php` so both mounts share one definition. It has
already been applied; it is kept for the record.

## Notes

- Files under `docs/migration/` beginning with `_` are intermediate artefacts and are
  git-ignored. The numbered `.md` files are the deliverables.
- Two documents are hand-written because they need judgement rather than extraction:
  `08-ER-RELATIONSHIPS.md` (from the join evidence `gen_er.php` produces) and
  `11-KNOWN-DEFECTS.md`.
- The line ranges in step 3 are fixed offsets into two Blade files. If those files change,
  the ranges need adjusting — the scripts will fail loudly rather than produce a wrong tree.
