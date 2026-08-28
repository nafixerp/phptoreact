# Deployment

Two deployables: a Laravel API (`backend/`) and a static React bundle (`frontend/dist`).
They can sit on one host or two.

---

## Requirements

| | Minimum | Notes |
|---|---|---|
| PHP | 8.2 | 8.4 tested. Extensions: `pdo_mysql`, `mbstring`, `openssl`, `json`, `bcmath`, `fileinfo` |
| MySQL / MariaDB | MySQL 5.7+ / MariaDB 10.4+ | Verified against MariaDB 10.11 with the production dump |
| Node | 20+ | Build only — not needed at runtime |
| Composer | 2.x | |
| Disk | schema + data + backups | `daybook` and `barcode` are the tables that grow |

---

## Development

```bash
git clone <repo> && cd <repo>

# ── Backend ────────────────────────────────────────────────────────────────
cd backend
composer install
cp .env.example .env
php artisan key:generate

# Point DB_DATABASE at the PRIMARY company database, then:
php artisan migrate           # 36 migrations, all additive
php artisan serve             # http://127.0.0.1:8000

# ── Frontend ───────────────────────────────────────────────────────────────
cd ../frontend
npm install
cp .env.example .env.local
npm run dev                   # http://127.0.0.1:5173
```

The Vite dev server proxies `/api` to the backend, so requests are same-origin and CORS
does not come into it.

**First sign-in.** Production `userd` may hold obsolete permission codes, in which case
every non-superuser is denied every screen — see defect D3. For a first look, create a user
whose code is `ADMIN`, `MGR` or `DEVELOPER`; those bypass the permission check.

---

## Production build

```bash
# Backend
cd backend
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Frontend
cd ../frontend
# VITE_API_URL must be the API's public URL, including /api/v1
echo 'VITE_API_URL=https://erp.example.com/api/v1' > .env.production
npm ci
npm run build                 # → frontend/dist
```

`php artisan config:cache` bakes `.env` into the cache. **Re-run it after any `.env`
change**, or the change will not take effect.

---

## What must not be served

`legacy-maintenance-scripts/` contains the scripts that used to sit at the document root:
`alter.php`, `install.php`, `bigdump.php`, `usm.php` and others. They execute arbitrary SQL,
several with no authentication (defect D4). They are kept for reference and **must never be
inside a web-served directory**.

Deploy only:

- `backend/` — with the document root pointed at `backend/public`
- `frontend/dist` — static files

Not: `legacy-maintenance-scripts/`, `docs/`, `tools/`, `complete_database_export.sql`
(84 MB of production data), or `backend/storage/app/backups`.

---

## Nginx

```nginx
# ── API ────────────────────────────────────────────────────────────────────
server {
    listen 443 ssl http2;
    server_name erp.example.com;

    ssl_certificate     /etc/letsencrypt/live/erp.example.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/erp.example.com/privkey.pem;

    root /var/www/erp/backend/public;
    index index.php;

    client_max_body_size 32M;      # document and image uploads

    add_header X-Content-Type-Options nosniff always;
    add_header X-Frame-Options SAMEORIGIN always;
    add_header Referrer-Policy strict-origin-when-cross-origin always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_read_timeout 300;  # some accounting reports legitimately take minutes
    }

    # Nothing outside public/ is reachable, but be explicit.
    location ~ /\.(?!well-known) { deny all; }
    location ~* \.(sql|log|ini|bak)$ { deny all; }
}

# ── React app ──────────────────────────────────────────────────────────────
server {
    listen 443 ssl http2;
    server_name app.example.com;

    ssl_certificate     /etc/letsencrypt/live/app.example.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/app.example.com/privkey.pem;

    root /var/www/erp/frontend/dist;
    index index.html;

    # Client-side routing: every path falls through to the bundle.
    location / {
        try_files $uri $uri/ /index.html;
    }

    # Hashed filenames — safe to cache indefinitely.
    location /assets/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # index.html must not be cached, or a deploy will not reach open browsers.
    location = /index.html {
        add_header Cache-Control "no-cache, must-revalidate";
    }
}
```

Set `FRONTEND_URLS=https://app.example.com` in `backend/.env` so CORS allows the app's
origin. Serving both from one origin avoids CORS entirely — put the React bundle at `/` and
the API at `/api`.

## Apache

```apache
<VirtualHost *:443>
    ServerName erp.example.com
    DocumentRoot /var/www/erp/backend/public

    <Directory /var/www/erp/backend/public>
        AllowOverride All
        Require all granted
    </Directory>

    # Never serve the quarantined maintenance scripts, whatever else is configured.
    <Directory /var/www/erp/legacy-maintenance-scripts>
        Require all denied
    </Directory>
</VirtualHost>
```

`backend/public/.htaccess` ships with Laravel's standard front-controller rules.

## Shared hosting

Workable, with two caveats.

1. Point the account's document root at `backend/public`. If the host will not allow that,
   move the contents of `backend/public` to `public_html` and edit the two `require` paths
   in `index.php` — do **not** leave the rest of `backend/` inside a served directory.
2. There is usually no cron. `App\Http\Middleware\RunBackupAutomation` already triggers the
   scheduled backup opportunistically on web requests, which is why it exists.

Serve `frontend/dist` from a subdirectory and set `VITE_API_URL` to the API's absolute URL.

---

## Scheduled tasks

One task exists: `backup:auto-run`, which runs the database backup when the configured time
is due.

```cron
* * * * * cd /var/www/erp/backend && php artisan schedule:run >> /dev/null 2>&1
```

On Windows, `scripts/run-laravel-scheduler-hidden.vbs` runs it without a console window.

## Queues

`QUEUE_CONNECTION=database` is configured but **no Job classes exist** — nothing is queued.
A worker is not needed. If jobs are added later:

```ini
[program:erp-worker]
command=php /var/www/erp/backend/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=1
```

---

## Backups

### Automatic

`App\Support\DatabaseBackupManager` runs on the schedule above, using the paths and time in
the `generals` settings table. Configure it from the Backup screen.

### Manual

```bash
mysqldump --single-transaction --routines --triggers --events \
  --databases goldapp | gzip > erp-$(date +%F-%H%M).sql.gz
```

`--single-transaction` takes a consistent snapshot without locking, so it can run during
trading hours on InnoDB.

Back up **every** company database — each company is a separate schema. List them with:

```sql
SELECT DISTINCT TABLE_SCHEMA FROM information_schema.TABLES WHERE TABLE_NAME = 'userm';
```

### Restore

```bash
gunzip < erp-2026-08-28-1430.sql.gz | mysql
cd backend && php artisan migrate --force
php ../tools/reconcile.php --check          # confirm the restore is internally consistent
```

`reconcile.php --check` verifies that every voucher balances, no posting references a
missing account, and no detail row is orphaned. Run it after every restore.

### Retention

Keep 7 daily, 4 weekly and 12 monthly copies, **off the server**. A backup on the same disk
as the database protects against nothing that actually happens.

---

## Verifying a deployment

```bash
# 1. The API answers, and knows which company it is serving
curl -s https://erp.example.com/api/v1/auth/bootstrap | jq .

# 2. Authentication works end to end
TOKEN=$(curl -s -X POST https://erp.example.com/api/v1/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"code":"ADMIN","password":"..."}' | jq -r .data.token)

curl -s https://erp.example.com/api/v1/auth/me -H "Authorization: Bearer $TOKEN" | jq .

# 3. Authorization is enforced (expect 401)
curl -s -o /dev/null -w '%{http_code}\n' https://erp.example.com/api/v1/masters/item-groups

# 4. The data is internally consistent
cd backend && php ../tools/reconcile.php --check

# 5. Every screen renders
SMOKE_PASSWORD=... node tools/browser-smoke.mjs
```

---

## Security checklist

- [ ] `APP_DEBUG=false` — otherwise stack traces reach users
- [ ] `APP_KEY` generated, and different per environment
- [ ] HTTPS everywhere; HSTS once certificates are stable
- [ ] `FRONTEND_URLS` names the exact origins — no wildcard
- [ ] `legacy-maintenance-scripts/` is not inside a served directory
- [ ] `complete_database_export.sql` is not deployed
- [ ] The MySQL user has rights on the company databases only, not `*.*`
- [ ] `backend/storage` and `backend/bootstrap/cache` are writable; nothing else is
- [ ] Backups run, and a restore has been tested
- [ ] **Defect D3** resolved — `userd` holds `MDI_*` codes, or an `ADMIN` user exists
- [ ] **Defect D1** decided — `API_REQUIRE_USER_CODE=true` unless there is a reason not to
- [ ] **Defect D2** planned — passwords are reversibly encrypted until re-hashed
- [ ] **Defect D16 acted on** — a private SSH key was committed to this repository. It has been removed from the tree, but **it is still in git history and must be rotated.** Removing the file does not end the exposure.

The last three are conditions inherited from the existing system, not from this migration.
They are described in [`docs/migration/11-KNOWN-DEFECTS.md`](docs/migration/11-KNOWN-DEFECTS.md).

---

## Rolling back

Every schema change this migration makes is additive, so a rollback needs no data restore:

```bash
cd backend && php artisan migrate:rollback --step=3
```

That drops `personal_access_tokens`, `audit_log` and the four report indexes. The original
application is untouched by all of this and keeps running throughout — which is what makes a
module-by-module rollout possible rather than a single cutover.
