<?php
/**
 * One-time transform: lift every `/api/...` route out of backend/routes/web.php into
 * backend/routes/legacy-api.php, with the `/api` prefix stripped so the file can be
 * mounted twice — once by web.php at `/api/...` (unchanged behaviour for the existing
 * Blade app) and once by api.php at `/api/v1/legacy/...` under token auth.
 */
$src = 'backend/routes/web.php';
$lines = file($src);

$uses = [];
foreach ($lines as $l) {
    if (preg_match('/^use App\\\\Http\\\\Controllers\\\\[A-Za-z0-9_]+;/', trim($l))) $uses[] = trim($l);
}
sort($uses);
$uses = array_values(array_unique($uses));

$out = [];
$keep = [];
$moved = 0;
foreach ($lines as $i => $l) {
    if (preg_match("#^(\s*)Route::([a-z]+)\(\s*'/api/(.*)$#", $l, $m) === 1) {
        $rest = "Route::{$m[2]}('/{$m[3]}";
        $out[] = rtrim($rest) . "\n";
        $moved++;
        continue;
    }
    $keep[] = $l;
}

$header = "<?php\n\n"
  . "/*\n"
  . "|--------------------------------------------------------------------------\n"
  . "| Legacy JSON endpoints\n"
  . "|--------------------------------------------------------------------------\n"
  . "|\n"
  . "| The {$moved} endpoints below were already returning JSON in the pre-migration\n"
  . "| application — the Blade views are vanilla-JS `fetch()` clients. They carry the\n"
  . "| whole of the existing business logic, so they are kept verbatim rather than\n"
  . "| rewritten, and are mounted from two places:\n"
  . "|\n"
  . "|   routes/web.php   →  /api/...            session auth, for the legacy Blade UI\n"
  . "|   routes/api.php   →  /api/v1/legacy/...  bearer-token auth + ApiPermissionGuard,\n"
  . "|                                           for the React front end\n"
  . "|\n"
  . "| Both mounts hit the same controller methods, so the two front ends can never\n"
  . "| drift apart. As a module is promoted to a first-class REST resource under\n"
  . "| /api/v1, its entries here are removed and the change is recorded in\n"
  . "| MIGRATION_STATUS.md — nothing is dropped silently.\n"
  . "|\n"
  . "| The paths below have no `/api` prefix; each mount supplies its own.\n"
  . "*/\n\n"
  . implode("\n", $uses) . "\n"
  . "use Illuminate\\Support\\Facades\\Route;\n\n";

file_put_contents('backend/routes/legacy-api.php', $header . implode('', $out));
file_put_contents($src, implode('', $keep));
echo "moved {$moved} routes into backend/routes/legacy-api.php\n";
