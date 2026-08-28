<?php
require 'backend/vendor/autoload.php';
$app = require 'backend/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$d = json_decode(file_get_contents('docs/migration/_modules.json'), true);
$map = $d['moduleConfigMap'];
$spec = $d['menuSpec'];

$resolve = function (?string $id) use ($map): array {
    if ($id === null || !isset($map[$id])) return ['url'=>null,'perm'=>null];
    $url = $map[$id]['url'] ?? null;
    if (!is_string($url) || $url === '') return ['url'=>null,'perm'=>null];
    $parts = parse_url($url);
    $path = $parts['path'] ?? $url;
    $query = [];
    parse_str($parts['query'] ?? '', $query);
    $req = Illuminate\Http\Request::create($path, 'GET', $query);
    try { $perm = App\Enums\Permission::matchPermissionForRequest($req); } catch (\Throwable) { $perm = null; }
    return ['url'=>$url, 'perm'=>$perm];
};

$walk = function (array $nodes) use (&$walk, $resolve): array {
    $out = [];
    foreach ($nodes as $n) {
        if (!is_array($n) || !isset($n['label'])) continue;
        $children = $n['children'] ?? null;
        if (is_array($children)) {
            $kids = $walk($children);
            if ($kids) $out[] = ['label'=>$n['label'], 'icon'=>$n['icon'] ?? null, 'children'=>$kids];
            continue;
        }
        $r = $resolve($n['id'] ?? null);
        $out[] = array_filter([
            'label' => $n['label'],
            'id' => $n['id'] ?? null,
            'icon' => $n['icon'] ?? null,
            'shortcut' => $n['key'] ?? null,
            'path' => $r['url'],
            'permission' => $r['perm'],
        ], fn($v) => $v !== null);
    }
    return $out;
};

$tree = [];
foreach ($spec as $top) {
    $items = $walk($top['items'] ?? []);
    if ($items) $tree[] = ['label'=>$top['label'], 'items'=>$items];
}

$count = 0; $withPerm = 0; $withPath = 0;
$c = function ($nodes) use (&$c, &$count, &$withPerm, &$withPath) {
    foreach ($nodes as $n) {
        if (isset($n['children'])) { $c($n['children']); continue; }
        $count++;
        if (!empty($n['permission'])) $withPerm++;
        if (!empty($n['path'])) $withPath++;
    }
};
foreach ($tree as $t) $c($t['items']);
echo "leaves=$count withPath=$withPath withPermission=$withPerm\n";

$export = var_export($tree, true);
$export = preg_replace('/^  /m', '    ', $export);
$php = "<?php\n\n"
  . "/*\n"
  . "|--------------------------------------------------------------------------\n"
  . "| Application navigation\n"
  . "|--------------------------------------------------------------------------\n"
  . "|\n"
  . "| Generated from the legacy dashboard's own definitions so the React sidebar is\n"
  . "| identical to the one users know today:\n"
  . "|\n"
  . "|   • structure + labels + icons + keyboard shortcuts\n"
  . "|       ← `menuSpec` in backend/resources/views/native/dashboard.blade.php\n"
  . "|   • target path for each item\n"
  . "|       ← `moduleConfigMap` in the same file\n"
  . "|   • permission code for each item\n"
  . "|       ← App\\Enums\\Permission::matchPermissionForRequest() applied to that path,\n"
  . "|         so the menu and the API guard can never disagree\n"
  . "|\n"
  . "| Items with `path => null` exist on the legacy menu but have no target registered in\n"
  . "| `moduleConfigMap`; they are placeholders in the original application. They are kept\n"
  . "| here (rather than dropped) so nothing disappears silently — the API marks them\n"
  . "| unavailable and the React sidebar renders them disabled.\n"
  . "|\n"
  . "| Regenerate with: php artisan navigation:sync\n"
  . "*/\n\n"
  . "return " . $export . ";\n";
file_put_contents('backend/config/navigation.php', $php);
echo "wrote backend/config/navigation.php (".number_format(strlen($php))." bytes)\n";
