<?php
$routes = json_decode(file_get_contents('docs/migration/_routes.json'), true);
$perms  = json_decode(file_get_contents('docs/migration/_route_perms.json'), true);

// blade files
$blades = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('backend/resources/views'));
foreach ($it as $f) if ($f->isFile() && str_ends_with($f->getFilename(), '.blade.php')) {
    $p = str_replace('\\','/',$f->getPathname());
    $blades[$p] = ['lines'=>count(file($p)), 'size'=>$f->getSize()];
}
ksort($blades);

// view('x.y') -> which route/controller renders it
$viewToRoute = [];
$ctrlFiles = glob('backend/app/Http/Controllers/*.php');
foreach ($ctrlFiles as $cf) {
    $src = file_get_contents($cf);
    preg_match_all("/view\(\s*'([a-z0-9_.\-]+)'/i", $src, $m);
    foreach ($m[1] as $v) $viewToRoute[$v][] = basename($cf, '.php');
}
// blade includes
$includes = [];
foreach ($blades as $p => $_) {
    $src = file_get_contents($p);
    preg_match_all("/@(?:include|extends|includeIf|component)\(\s*'([a-z0-9_.\-]+)'/i", $src, $m);
    foreach ($m[1] as $v) $includes[$v][] = $p;
}

function bladeToView(string $path): string {
    $v = preg_replace('#^backend/resources/views/#','',$path);
    $v = preg_replace('#\.blade\.php$#','',$v);
    return str_replace('/', '.', $v);
}
function reactPath(string $path): string {
    $v = preg_replace('#^backend/resources/views/#','',$path);
    $v = preg_replace('#\.blade\.php$#','',$v);
    $parts = explode('/', $v);
    $file = array_pop($parts);
    $studly = fn($s) => str_replace(' ','',ucwords(str_replace(['-','_','.'],' ',$s)));
    $dir = $parts ? implode('/', array_map(fn($p)=>strtolower($p), $parts)).'/' : '';
    $base = $studly($file);
    $group = $parts ? strtolower($parts[0]) : strtolower($file);
    return "frontend/src/pages/{$dir}{$base}.jsx";
}

$o  = "# Screen Mapping — Blade → React\n\n";
$o .= "Every `.blade.php` file in `resources/views` is listed. **".count($blades)." files**, ";
$tl=0; foreach($blades as $b) $tl += $b['lines'];
$o .= number_format($tl)." lines total.\n\n";
$o .= "Classification:\n\n";
$o .= "- **Page** — rendered by a controller via `view(...)`; becomes a React page component.\n";
$o .= "- **Partial** — `@include`d by another view; becomes a React component under `components/`.\n";
$o .= "- **Print template** — a print/receipt layout; becomes a React print view + backend print-data endpoint.\n";
$o .= "- **Layout** — shell/wrapper; folded into `layouts/AppLayout.jsx`.\n";
$o .= "- **Error page** — handled by the SPA error boundary / status pages.\n\n";
$o .= "| # | Blade file | Lines | Type | Rendered by | React target |\n|---|---|---|---|---|---|\n";
$i=0; $counts=['Page'=>0,'Partial'=>0,'Print template'=>0,'Layout'=>0,'Error page'=>0,'Unreferenced'=>0];
foreach ($blades as $p => $meta) {
    $i++;
    $view = bladeToView($p);
    $renderers = $viewToRoute[$view] ?? [];
    $inc = $includes[$view] ?? [];
    if (str_contains($p, '/errors/')) $type = 'Error page';
    elseif (preg_match('#(layout|app)\.blade\.php$#', $p) && str_contains($p,'partials')) $type='Layout';
    elseif (preg_match('#(print|receipt|voucher|invoice-print|reprint|passbook)#i', basename($p))) $type = 'Print template';
    elseif ($renderers) $type = 'Page';
    elseif ($inc) $type = 'Partial';
    else $type = 'Unreferenced';
    $counts[$type] = ($counts[$type] ?? 0) + 1;
    $by = $renderers ? '`'.implode('`, `', array_unique($renderers)).'`' : ($inc ? 'included by '.count($inc).' view(s)' : '_—_');
    $target = $type === 'Partial' ? str_replace('/pages/','/components/', reactPath($p)) : reactPath($p);
    $o .= "| $i | `".preg_replace('#^backend/resources/views/#','',$p)."` | {$meta['lines']} | $type | $by | `$target` |\n";
}
$o .= "\n## Summary\n\n| Type | Count |\n|---|---|\n";
foreach ($counts as $k=>$v) $o .= "| $k | $v |\n";
$o .= "| **Total** | **".count($blades)."** |\n";
file_put_contents('docs/migration/05-SCREEN-MAPPING.md', $o);
echo "wrote 05-SCREEN-MAPPING.md — ".count($blades)." blades\n";
print_r($counts);
