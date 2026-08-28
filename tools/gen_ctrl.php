<?php
$routes = json_decode(file_get_contents('docs/migration/_routes.json'), true);
$perms  = json_decode(file_get_contents('docs/migration/_route_perms.json'), true);

$routed = [];  // Ctrl => [method => [uris]]
foreach ($routes as $r) {
    if ($r['action'] === 'Closure') continue;
    [$c,$m] = array_pad(explode('@', $r['action']), 2, '__invoke');
    $c = str_replace('App\\Http\\Controllers\\','',$c);
    $routed[$c][$m][] = $r['uri'];
}

$files = glob('backend/app/Http/Controllers/*.php');
sort($files);
$o  = "# Controller Inventory & Logic Mapping\n\n";
$o .= "Every controller under `app/Http/Controllers` with every **public** method, its route bindings, and its\n";
$o .= "migration disposition. A public method with no route is flagged so it cannot be silently dropped.\n\n";

$totalPub = 0; $totalRouted = 0; $orphans = [];
$rows = '';
foreach ($files as $f) {
    $name = basename($f, '.php');
    if ($name === 'Controller') continue;
    $src = file_get_contents($f);
    $lines = substr_count($src, "\n") + 1;
    preg_match_all('/^\s{4}public function ([a-zA-Z0-9_]+)\s*\(/m', $src, $m);
    $pub = $m[1] ?? [];
    $pub = array_values(array_filter($pub, fn($x)=>$x !== '__construct'));
    $totalPub += count($pub);
    // tables touched
    preg_match_all("/(?:DB::table|->table|->from|->join|->leftJoin)\(\s*['\"]([a-z0-9_]+)(?:\s+as\s+\w+)?['\"]/i", $src, $tm);
    $tables = array_values(array_unique(array_map('strtolower', $tm[1] ?? [])));
    sort($tables);
    $hasTx = preg_match('/DB::(beginTransaction|transaction)/', $src) === 1;
    $hasCsv = preg_match('/fputcsv|text\/csv|Content-Disposition/i', $src) === 1;

    $o2  = "## `$name`\n\n";
    $o2 .= "- Source: `app/Http/Controllers/$name.php` (".number_format($lines)." lines)\n";
    $o2 .= "- Public methods: **".count($pub)."**\n";
    $o2 .= "- Tables touched: ".($tables ? '`'.implode('`, `', $tables).'`' : '_none directly_')."\n";
    $o2 .= "- DB transactions: ".($hasTx ? '**yes** — must be preserved in the API layer' : 'no')."\n";
    $o2 .= "- File download / CSV: ".($hasCsv ? '**yes**' : 'no')."\n\n";
    $o2 .= "| Method | Routed at | HTTP | Permission | Disposition |\n|---|---|---|---|---|\n";
    foreach ($pub as $mth) {
        $uris = $routed[$name][$mth] ?? [];
        if ($uris) $totalRouted++;
        else $orphans[] = "$name@$mth";
        $u = $uris ? '`/'.implode('`, `/', array_map(fn($x)=>ltrim($x,'/'), $uris)).'`' : '**no route**';
        $p = null;
        foreach ($uris as $x) { if (!empty($perms[$x])) { $p = $perms[$x]; break; } }
        $verbs = [];
        foreach ($routes as $r) if (in_array($r['uri'], $uris, true)) $verbs[] = $r['method'];
        $verbs = implode(', ', array_unique($verbs));
        $disp = $uris ? 'Migrate to API' : 'Verify: internal helper or dead code — see notes';
        $o2 .= "| `$mth()` | $u | ".($verbs ?: '—')." | ".($p ? "`$p`" : '_none_')." | $disp |\n";
    }
    $o2 .= "\n";
    $rows .= $o2;
}
$o .= "- Controllers: **".(count($files)-1)."**\n";
$o .= "- Public methods: **$totalPub**\n";
$o .= "- Public methods bound to a route: **$totalRouted**\n";
$o .= "- Public methods with no route (helpers / static utilities / dead code): **".count($orphans)."**\n\n";
$o .= "## Unrouted public methods\n\nThese are listed so §57 (hidden features) and §110 (final audit) can be satisfied.\n";
$o .= "Most are `public static` helpers called from other controllers or Blade views.\n\n";
foreach ($orphans as $x) $o .= "- `$x`\n";
$o .= "\n---\n\n";
file_put_contents('docs/migration/07-CONTROLLER-INVENTORY.md', $o.$rows);
echo "wrote 07-CONTROLLER-INVENTORY.md\n";
echo "controllers=".(count($files)-1)." publicMethods=$totalPub routed=$totalRouted orphans=".count($orphans)."\n";
