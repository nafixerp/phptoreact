# Migration analysis tools

Scripts that regenerate the documents in `docs/migration/` and `backend/config/navigation.php`
directly from the Laravel source. Run them from the **repository root**, in this order.

```bash
# 0. prerequisites
cd backend && composer install && cd ..
php backend/artisan route:list --json > docs/migration/_routes.json

# 1. schema
awk '/^CREATE TABLE/,/^\) ENGINE/' complete_database_export.sql > docs/migration/_schema_ddl.sql
php tools/analyze_db.php docs/migration/_schema_ddl.sql docs/migration/_tables.json
php tools/scan_usage2.php

# 2. permissions + menu
sed -n '290,837p' backend/resources/views/user-access/index.blade.php > docs/migration/_menu_raw.js
node tools/parse_menu.mjs docs/migration/_menu_raw.js docs/migration/_menu.json
php tools/map_perms.php

# 3. navigation tree consumed by the API and the React sidebar
node tools/extract_nav.mjs <scratch-dir>       # writes docs/migration/_modules.json
php tools/gen_nav.php                          # writes backend/config/navigation.php

# 4. documents
php tools/gen_routes_md.php     # 04-ROUTE-MAPPING.md
php tools/gen_db_md.php         # 03-DATABASE-DICTIONARY.md
php tools/gen_perm_module.php   # 02-MODULE-INVENTORY.md, 06-PERMISSIONS.md
php tools/gen_screens.php       # 05-SCREEN-MAPPING.md
php tools/gen_ctrl.php          # 07-CONTROLLER-INVENTORY.md
php tools/gen_er.php            # join-pattern evidence for 08-ER-RELATIONSHIPS.md
```

Files beginning with `_` under `docs/migration/` are intermediate artefacts and are
git-ignored; the numbered `.md` files are the deliverables.
