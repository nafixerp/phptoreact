<?php
require 'backend/vendor/autoload.php';
$app = require 'backend/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$all     = App\Enums\Permission::all();
$grouped = App\Enums\Permission::grouped();
$routePerms = json_decode(file_get_contents('docs/migration/_route_perms.json'), true);
$routes  = json_decode(file_get_contents('docs/migration/_routes.json'), true);
$nav     = App\Support\MenuBuilder::leaves();

$act = [];
foreach ($routes as $r) $act[$r['uri']] = str_replace('App\\Http\\Controllers\\','',$r['action']);

$permRoutes = [];
foreach ($routePerms as $u => $p) if ($p) $permRoutes[$p][] = $u;

$navByPerm = [];
foreach ($nav as $l) if (!empty($l['permission'])) $navByPerm[$l['permission']][] = implode(' › ', $l['trail']);

$mdi = array_filter(array_keys($all), fn($k)=>str_starts_with($k,'MDI_'));
$flags = array_filter(array_keys($all), fn($k)=>!str_starts_with($k,'MDI_'));

$o  = "# 06 — Permission & Authorization Map\n\n";
$o .= "## 1. How authorization works in the Laravel source\n\n";
$o .= "| Layer | Mechanism |\n|---|---|\n";
$o .= "| Storage | Table `userd` — one row per (`code`, `menuitem`). An **allow-list**: the user must hold the row. |\n";
$o .= "| Enforcement | `App\\Http\\Middleware\\CheckMenuAccess`, appended to the `web` group in `bootstrap/app.php`. |\n";
$o .= "| Route → permission | `App\\Enums\\Permission::matchPermissionForRequest()` — 922 lines of path + query-parameter regexes. |\n";
$o .= "| Catalogue | `App\\Enums\\Permission::all()` — **".count($all)." codes** in ".count($grouped)." groups. |\n";
$o .= "| Superuser bypass | User codes `ADMIN`, `MGR`, `DEVELOPER` skip every check. |\n";
$o .= "| Read-only | `userd.menuitem = 'READONLY'` → session `readonly = Y`; write controls hidden in Blade. |\n";
$o .= "| Menu | `MDI_MENU_LAYOUT` (`resources/views/user-access/index.blade.php`) is the permission tree shown on the Provide Access screen. |\n";
$o .= "| Fallback | If table `userd` does not exist, **all** access is granted. |\n\n";

$o .= "## 2. Two kinds of permission\n\n";
$o .= "| Kind | Count | Meaning | Example |\n|---|---:|---|---|\n";
$o .= "| `MDI_*` — **menu access** | ".count($mdi)." | Gates a whole screen. Returned by `matchPermissionForRequest()`; checked by `CheckMenuAccess`. | `MDI_SALES_BILL_NEW` |\n";
$o .= "| **Behavioural flags** | ".count($flags)." | Not route-gated. Read individually by controllers and views to allow/deny an *action within* a screen, or to hide a figure. Several are **negative** (`AFTERDATE` = *don't* allow after-date entry). | `ALLOWSALESCANCELLATION`, `AFTERDATE`, `READONLY` |\n\n";
$o .= "Both kinds live in the same `userd.menuitem` column. The migrated API keeps that single store —\n";
$o .= "no new permission tables — so existing grants continue to work unchanged.\n\n";

$o .= "### ⚠ Finding: the production database uses a *third*, obsolete vocabulary\n\n";
$o .= "The supplied production dump (`complete_database_export.sql`) contains **109 `userd` rows across 4 users**,\n";
$o .= "and **not one of them is an `MDI_*` code**. The values are PowerBuilder menu identifiers from the\n";
$o .= "system this application replaced — `m_tran_purch_edit`, `m_reprt_stkledger_itembased`,\n";
$o .= "`m_mast_users_provideaccess` — mixed with behavioural flags the Laravel code *does* recognise\n";
$o .= "(`AFTERDATE`, `CREDIT`, `ADMINBUTTON`, `ALLOWBCDETEDITINSALES`, `KURICOLLNEDIT`, …).\n\n";
$o .= "Consequences in the **existing** application, verified against the dump:\n\n";
$o .= "1. No user in the dump is `ADMIN`, `MGR` or `DEVELOPER`, so nobody gets the superuser bypass.\n";
$o .= "2. `CheckMenuAccess` therefore finds no matching `MDI_*` grant for any user and returns **403** for\n";
$o .= "   every screen except the dashboard shell.\n";
$o .= "3. The behavioural flags **do** work, because controllers read them by name rather than through the matcher.\n\n";
$o .= "This is reported, not silently corrected (§59, §108). The migrated system behaves identically —\n";
$o .= "same matcher, same table, same result — and the operational fix is a data task: grant `MDI_*` codes\n";
$o .= "through the Provide Access screen, or create an `ADMIN` user. `docs/migration/10-DATA-MIGRATION-PLAN.md`\n";
$o .= "carries a mapping from the obsolete `m_*` identifiers to their `MDI_*` equivalents so existing grants\n";
$o .= "can be translated rather than re-entered by hand.\n\n";

$o .= "## 3. Migration decisions\n\n";
$o .= "1. `userd` remains the single source of truth. No new tables, no re-grant.\n";
$o .= "2. `Permission::matchPermissionForRequest()` is reused **verbatim** by `ApiPermissionGuard`, so a\n";
$o .= "   route's required permission is byte-identical in both systems.\n";
$o .= "3. The React sidebar comes from `GET /api/v1/auth/menu`, which filters `config/navigation.php` by the\n";
$o .= "   caller's grants. **That filtering is cosmetic** — every endpoint is independently guarded (§9).\n";
$o .= "4. `READONLY` is enforced server-side: `ApiPermissionGuard` rejects `POST`/`PUT`/`PATCH`/`DELETE`\n";
$o .= "   for a read-only user before the controller runs.\n";
$o .= "5. The company database comes from the bearer token, never from the request (audit finding R4).\n\n";

$o .= "## 4. Permission catalogue (".count($all).")\n\n";
foreach ($grouped as $g => $codes) {
    $o .= "### $g (".count($codes).")\n\n";
    $o .= "| Code | Description | Menu location | Routes guarded |\n|---|---|---|---|\n";
    foreach ($codes as $c) {
        $loc = isset($navByPerm[$c]) ? implode('<br>', array_slice(array_unique($navByPerm[$c]),0,3)) : '_not on the menu_';
        $n = count($permRoutes[$c] ?? []);
        $o .= "| `$c` | ".($all[$c] ?? '—')." | $loc | $n |\n";
    }
    $o .= "\n";
}
$ungrouped = array_diff(array_keys($all), array_merge(...array_values($grouped)));
if ($ungrouped) {
    $o .= "### Not listed in `Permission::grouped()` (".count($ungrouped).")\n\n";
    $o .= "These are returned by `Permission::all()` but do not appear on the Provide Access screen's grouped\n";
    $o .= "view, so they cannot be granted through the UI today.\n\n";
    $o .= "| Code | Description | Routes guarded |\n|---|---|---|\n";
    foreach ($ungrouped as $c) $o .= "| `$c` | ".($all[$c] ?? '—')." | ".count($permRoutes[$c] ?? [])." |\n";
    $o .= "\n";
}

$noRoute = array_filter($routePerms, fn($v)=>$v===null);
$o .= "## 5. Routes that resolve to no permission (".count($noRoute).")\n\n";
$o .= "`matchPermissionForRequest()` returns `null` for these, so any authenticated user may call them.\n";
$o .= "They are enumerated here so none is overlooked (§57, §110, §114).\n\n";
$o .= "| Route | Handler | Classification |\n|---|---|---|\n";
foreach ($noRoute as $uri => $_) {
    $a = $act[$uri] ?? '?';
    $cls = 'Shared helper — authenticated only';
    if (in_array($uri, ['login','logout','up','/'], true)) $cls = '**Public** (pre-authentication)';
    elseif (preg_match('#(search|help|lookup|popup|autocomplete)#i',$uri)) $cls = 'Lookup / autocomplete — authenticated only';
    elseif (preg_match('#(print|reprint)#i',$uri)) $cls = 'Print view — authenticated only';
    $o .= "| `/".ltrim($uri,'/')."` | `$a` | $cls |\n";
}
file_put_contents('docs/migration/06-PERMISSIONS.md', $o);
echo "wrote 06-PERMISSIONS.md — ".count($all)." permissions, ".count($noRoute)." unguarded routes\n";
