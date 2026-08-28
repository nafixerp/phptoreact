<?php
/**
 * Generates backend/config/reports.php — the catalogue the report proxy serves.
 *
 * Every navigable screen whose target renders a Blade view and sits under a reporting
 * menu becomes a report entry: its controller@method, permission, legacy path and the
 * query parameters its controller actually reads.
 */
require 'backend/vendor/autoload.php';
$app = require 'backend/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$routes = json_decode(file_get_contents('docs/migration/_routes.json'), true);
$byUri = [];
foreach ($routes as $r) {
    if (!str_contains($r['method'], 'GET')) continue;
    $byUri[trim($r['uri'], '/')] = $r['action'];
}

/** Menus whose leaves are reports. */
$reportMenus = ['Reports', 'Accounts Reports', 'Sales Reports', 'Sheme/Chitty'];

/** Query parameters a controller reads, discovered from its source. */
$paramsFor = function (string $controller): array {
    $file = 'backend/app/Http/Controllers/' . str_replace('App\\Http\\Controllers\\', '', $controller) . '.php';
    if (!is_file($file)) return [];
    $src = file_get_contents($file);
    preg_match_all("/->query\(\s*'([a-z0-9_]+)'/i", $src, $m1);
    preg_match_all("/->input\(\s*'([a-z0-9_]+)'/i", $src, $m2);
    preg_match_all("/->has\(\s*'([a-z0-9_]+)'\s*\)/i", $src, $m3);
    preg_match_all("/->boolean\(\s*'([a-z0-9_]+)'/i", $src, $m4);
    $all = array_merge($m1[1] ?? [], $m2[1] ?? [], $m3[1] ?? [], $m4[1] ?? []);
    $all = array_values(array_unique(array_map('strtolower', $all)));
    sort($all);
    return $all;
};

$typeFor = function (string $name): string {
    if (preg_match('/^(date1|date2|from|to|fdate|tdate|dt1|dt2|.*date.*)$/', $name)) return 'date';
    if (preg_match('/^(show|breakday|withdiff|detail|summary|all|include.*)$/', $name)) return 'boolean';
    if (preg_match('/^(page|per_page|limit|offset|level|control|form)$/', $name)) return 'number';
    return 'text';
};

$reports = [];
$seen = [];
$walk = function (array $nodes, string $group) use (&$walk, &$reports, &$seen, $byUri, $paramsFor, $typeFor) {
    foreach ($nodes as $n) {
        if (isset($n['children'])) { $walk($n['children'], $group); continue; }
        $path = $n['path'] ?? null;
        if (!$path) continue;
        $parts = parse_url($path);
        $uri = trim($parts['path'] ?? '', '/');
        $action = $byUri[$uri] ?? null;
        if ($action === null || $action === 'Closure') continue;
        [$controller, $method] = array_pad(explode('@', $action), 2, 'index');

        $key = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $uri));
        $key = trim($key, '-');
        if ($key === '' || isset($seen[$key])) continue;
        $seen[$key] = true;

        $defaults = [];
        parse_str($parts['query'] ?? '', $defaults);

        $params = $paramsFor($controller);
        // Keep only parameters that look like report filters.
        $params = array_values(array_filter($params, fn($p) => !in_array($p, [
            'action','mode','code','id','slno','_token','company_db','password','token',
        ], true)));
        $params = array_slice($params, 0, 20);

        $reports[$key] = [
            'title' => $n['label'],
            'group' => $group,
            'permission' => $n['permission'] ?? null,
            'controller' => $controller,
            'method' => $method,
            'legacy_path' => $path,
            'query_defaults' => $defaults ?: (object) [],
            'filters' => array_map(fn($p) => ['name' => $p, 'type' => $typeFor($p)], $params),
        ];
    }
};

foreach (config('navigation') as $top) {
    if (!in_array($top['label'], $reportMenus, true)) continue;
    $walk($top['items'], $top['label']);
}

ksort($reports);

$export = var_export($reports, true);
$export = preg_replace("/\\\\?\(object\\\\?\) array\(\s*\)/", '[]', $export);
$export = str_replace("\\(object\\) array(\n  )", '[]', $export);
$php = "<?php\n\n"
 . "/*\n"
 . "|--------------------------------------------------------------------------\n"
 . "| Report catalogue\n"
 . "|--------------------------------------------------------------------------\n"
 . "|\n"
 . "| Consumed by App\\Http\\Controllers\\Api\\Reports\\ReportController, which runs the\n"
 . "| named controller method and returns the data its Blade view would have rendered.\n"
 . "| The report's SQL is therefore never re-implemented — the figures React shows are\n"
 . "| produced by the same query the business already reconciles against (§93, §55).\n"
 . "|\n"
 . "| Each entry:\n"
 . "|   title            label shown in the UI (from the legacy menu)\n"
 . "|   group            menu section it belongs to\n"
 . "|   permission       MDI_* code required; enforced by ApiPermissionGuard\n"
 . "|   controller       legacy controller that owns the query\n"
 . "|   method           method to call\n"
 . "|   legacy_path      the pre-migration URL, for tracing and comparison\n"
 . "|   query_defaults   parameters baked into the menu link (e.g. ?tab=trial)\n"
 . "|   filters          request parameters the controller actually reads, discovered\n"
 . "|                    by scanning its source for query()/input()/has()/boolean()\n"
 . "|\n"
 . "| Regenerate with: php tools/gen_reports_config.php\n"
 . "*/\n\n"
 . "return " . $export . ";\n";
file_put_contents('backend/config/reports.php', $php);
echo "wrote backend/config/reports.php — " . count($reports) . " reports\n";
$byGroup = [];
foreach ($reports as $r) $byGroup[$r['group']] = ($byGroup[$r['group']] ?? 0) + 1;
foreach ($byGroup as $g => $n) echo "  $g: $n\n";
