<?php
$routes = json_decode(file_get_contents('docs/migration/_routes.json'), true);
$menu   = json_decode(file_get_contents('docs/migration/_menu.json'), true);

// build permission -> label map
$permLabel = [];
foreach ($menu as $top) foreach ($top['groups'] ?? [] as $g) foreach ($g['items'] ?? [] as $it)
    $permLabel[$it['code']] = $top['label'].' › '.$g['label'].' › '.$it['label'];

// group routes by controller
$byCtrl = [];
foreach ($routes as $r) {
    $a = $r['action'];
    if ($a === 'Closure') { $byCtrl['(closure)'][] = $r + ['m' => '-']; continue; }
    [$c, $m] = array_pad(explode('@', $a), 2, '__invoke');
    $c = str_replace('App\\Http\\Controllers\\', '', $c);
    $byCtrl[$c][] = $r + ['m' => $m];
}
ksort($byCtrl);

$out  = "# Route Mapping — Laravel → REST API → React\n\n";
$out .= "Generated from `php artisan route:list` on the current source tree.\n\n";
$out .= "- Total registered routes: **".count($routes)."**\n";
$out .= "- Controllers referenced: **".(count($byCtrl) - (isset($byCtrl['(closure)'])?1:0))."**\n";
$n_api = 0; foreach ($routes as $r) if (str_starts_with($r['uri'], 'api/')) $n_api++;
$out .= "- Routes already returning JSON (`api/*`): **$n_api**\n";
$out .= "- Routes rendering Blade views: **".(count($routes) - $n_api)."**\n\n";
$out .= "## Legend\n\n";
$out .= "| Column | Meaning |\n|---|---|\n";
$out .= "| Laravel URI | Path registered in `routes/web.php` |\n";
$out .= "| Method | HTTP verb(s) |\n";
$out .= "| Controller@method | Handler (source of truth for business logic) |\n";
$out .= "| Target API | Endpoint exposed by `backend/routes/api.php` in the migrated system |\n";
$out .= "| React route | SPA path, or `—` for pure data endpoints |\n\n";

foreach ($byCtrl as $ctrl => $rs) {
    $out .= "## $ctrl\n\n";
    $out .= "| Laravel URI | Method | Controller@method | Target API | React route |\n|---|---|---|---|---|\n";
    usort($rs, fn($a,$b)=>strcmp($a['uri'],$b['uri']));
    foreach ($rs as $r) {
        $uri = '/'.ltrim($r['uri'], '/');
        $isApi = str_starts_with($r['uri'], 'api/');
        $api = $isApi ? $uri : '/api'.$uri;
        $react = $isApi ? '—' : $uri;
        $out .= "| `$uri` | ".$r['method']." | `".$ctrl.'@'.$r['m']."` | `$api` | ".($react==='—'?'—':"`$react`")." |\n";
    }
    $out .= "\n";
}
file_put_contents('docs/migration/04-ROUTE-MAPPING.md', $out);
echo "wrote 04-ROUTE-MAPPING.md (".strlen($out)." bytes, ".count($byCtrl)." controller sections)\n";
