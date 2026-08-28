<?php
require 'backend/vendor/autoload.php';
$app = require 'backend/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$routes = json_decode(file_get_contents('docs/migration/_routes.json'), true);
$perms  = json_decode(file_get_contents('docs/migration/_route_perms.json'), true);
$act = [];
foreach ($routes as $r) $act[$r['uri']] = str_replace('App\\Http\\Controllers\\','',$r['action']);
$permRoutes = [];
foreach ($perms as $u=>$p) if ($p) $permRoutes[$p][] = $u;

$nav = config('navigation');
$leaves = App\Support\MenuBuilder::leaves();

$o  = "# 02 — Module & Sub-module Inventory\n\n";
$o .= "The complete, **discovered** module list. Nothing here is assumed: it is the legacy dashboard's own\n";
$o .= "`menuSpec` tree (labels, icons, keyboard shortcuts) joined to its `moduleConfigMap` (target paths),\n";
$o .= "with the permission for each item resolved by running its path through\n";
$o .= "`App\\Enums\\Permission::matchPermissionForRequest()`.\n\n";
$total = count($leaves);
$withPath = count(array_filter($leaves, fn($l)=>!empty($l['path'])));
$withPerm = count(array_filter($leaves, fn($l)=>!empty($l['permission'])));
$o .= "- Top-level menus: **".count($nav)."**\n";
$o .= "- Navigable screens (leaves): **$total**\n";
$o .= "- Screens with a registered target: **$withPath**\n";
$o .= "- Screens with no target — placeholders in the legacy app: **".($total-$withPath)."**\n";
$o .= "- Screens gated by a permission: **$withPerm**\n\n";
$o .= "Screens with no registered target are kept in `backend/config/navigation.php` with `path => null`.\n";
$o .= "The API marks them unavailable and React renders them disabled, so nothing disappears silently (§111).\n\n";

$render = function(array $nodes, int $depth) use (&$render, $permRoutes, $act): string {
    $s = '';
    foreach ($nodes as $n) {
        if (isset($n['children'])) {
            $s .= str_repeat('#', min(6, $depth))." ".$n['label']."\n\n";
            $s .= $render($n['children'], $depth+1);
            continue;
        }
        $rs = $permRoutes[$n['permission'] ?? ''] ?? [];
        $handlers = [];
        foreach ($rs as $u) { $h = explode('@', $act[$u] ?? '')[0]; if ($h && !in_array($h,$handlers,true)) $handlers[]=$h; }
        $s .= "| ".$n['label']." | `".($n['id'] ?? '—')."` | ".(!empty($n['path']) ? '`'.$n['path'].'`' : '**no target**')
           .  " | ".(!empty($n['permission']) ? '`'.$n['permission'].'`' : '_none_')
           .  " | ".count($rs)." | ".($handlers ? '`'.implode('`, `', array_slice($handlers,0,3)).'`' : '_—_')." |\n";
    }
    return $s;
};

$hdr = "| Screen | Module id | Legacy path | Permission | Routes | Handler |\n|---|---|---|---|---|---|\n";
foreach ($nav as $top) {
    $o .= "## ".$top['label']."\n\n";
    // split direct leaves from child groups
    $direct = array_values(array_filter($top['items'], fn($n)=>!isset($n['children'])));
    $groups = array_values(array_filter($top['items'], fn($n)=>isset($n['children'])));
    if ($direct) { $o .= $hdr . $render($direct, 3) . "\n"; }
    foreach ($groups as $g) {
        $o .= "### ".$g['label']."\n\n";
        $sub = array_values(array_filter($g['children'], fn($n)=>isset($n['children'])));
        $lf  = array_values(array_filter($g['children'], fn($n)=>!isset($n['children'])));
        if ($lf) $o .= $hdr . $render($lf, 4) . "\n";
        foreach ($sub as $s2) {
            $o .= "#### ".$s2['label']."\n\n";
            $o .= $hdr . $render($s2['children'], 5) . "\n";
        }
    }
}
file_put_contents('docs/migration/02-MODULE-INVENTORY.md', $o);
echo "wrote 02-MODULE-INVENTORY.md — $total screens\n";
